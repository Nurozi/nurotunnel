'use strict';

const tg = window.Telegram?.WebApp;
const num = new Intl.NumberFormat('fa-IR');
const f = value => num.format(Number(value) || 0);
const money = value => f(value) + ' تومان';
const esc = value => String(value ?? '').replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
})[char]);
const localDate = seconds => new Intl.DateTimeFormat('fa-IR', { timeZone: 'Asia/Tehran', dateStyle: 'medium' }).format(seconds * 1000);
const secondsLeft = value => Math.max(0, Number(value || 0) - Date.now() / 1000);

const mainNav = [
    ['home','⌂','خانه'], ['buy','⊕','خرید اشتراک'], ['services','▣','سرویس‌های من'], ['orders','≡','سفارش‌ها']
];
const moreNav = [
    ['trial','⚡','سرویس آزمایشی'], ['partner','🤝','نمایندگی'], ['invite','🧧','دعوت دوستان'],
    ['wheel','🎡','گردونه شانس'], ['help','💬','پشتیبانی'], ['services','🔄','تمدید سرویس'],
    ['pricing','📋','تعرفه‌ها']
];
const labels = Object.fromEntries([...moreNav, ...mainNav, ['detail','جزئیات سرویس']].map(([key,icon,label]) => [key,label ?? icon]));
const reasons = {
    gateway_topup:'شارژ کیف پول', miniapp_purchase:'خرید از مینی‌اپ', service_purchase_debit:'خرید اشتراک',
    service_extend_time:'خرید زمان اضافه', agent_application_fee:'هزینهٔ نمایندگی', deposit_cashback:'پاداش شارژ',
    affiliate_signup_gift:'هدیه ثبت دعوت', membership_referral_gift:'سهم معرف از هدیه عضویت',
    membership_join_gift:'هدیه عضویت با لینک دعوت', affiliate_commission_bot:'پورسانت خرید دوست',
    affiliate_first_purchase:'پورسانت اولین خرید دوست', affiliate_purchase:'پورسانت خرید دوست'
};
const stateNames = {
    active:'فعال', sendedwarn:'فعال', expired:'منقضی', end_of_time:'پایان اعتبار',
    end_of_volume:'پایان حجم', limited:'پایان حجم', on_hold:'در انتظار اتصال',
    send_on_hold:'در انتظار اتصال', disabled:'غیرفعال', Unsuccessful:'وضعیت نامشخص'
};
let token = '';
let route = 'home';
let trail = [];
let page = 1;
let query = '';
let direction = 'all';
let username = '';
let detail = null;
let toastTimer;
let purchasePending = false;
let currentOrder = null;
let botPending = false;
let dashboard;
let shop = { step:0, selections:{}, options:[], custom:false };
let request;
const view = document.querySelector('#view');

const button = (text, action, style = '', value = '') =>
    `<button type="button" class="btn ${style}" data-action="${action}" data-value="${esc(value)}">${esc(text)}</button>`;
const navButton = ([key,icon,label], mobile = false) => `<button type="button" class="nav" data-action="go" data-value="${key}" ${route===key||(route==='detail'&&key==='services')?'aria-current="page"':''}><i aria-hidden="true">${icon}</i>${mobile&&key==='services'?'سرویس‌ها':mobile&&key==='buy'?'خرید':label}</button>`;
const quick = ([key,icon,label]) => `<button type="button" class="quick" data-action="go" data-value="${key}"><i aria-hidden="true">${icon}</i><b>${label}</b></button>`;
const title = (name, subtitle = '') => `<div class="title-row"><h1>${esc(name)}</h1></div>${subtitle?`<p class="sub">${esc(subtitle)}</p>`:''}`;
const isTab = key => mainNav.some(([tab]) => tab === key);
const canGoBack = () => !isTab(route) && trail.length > 0;
const navigation = () => canGoBack() ? `<div class="service-actions spaced">${button('↩️ صفحه قبل','back')}</div>` : '';
const card = (name, body) => `<section class="card page-card"><h2>${esc(name)}</h2>${body}</section>`;
const chat = (label, section, primary = false) => button(label,'bot',primary?'primary':'',section);
const stateLabel = data => {
    const active = ['active','sendedwarn'].includes(data.status);
    const warning = active && data.expires_at && secondsLeft(data.expires_at) <= 5 * 86400;
    return `<span class="chip ${!active||warning?'warn':''}">${warning?'نزدیک انقضا':(stateNames[data.status]||'وضعیت نامشخص')}</span>`;
};
const serverMessage = status => ({
    400:'درخواست معتبر نیست.', 401:'نشست تمام شده. مینی‌اپ را دوباره از ربات باز کنید.',
    402:'دسترسی حساب محدود است.', 403:'این گزینه یا نشست در دسترس نیست. از ربات دوباره وارد شوید.',
    404:'مورد درخواست پیدا نشد.', 409:'قیمت تغییر کرده. پیش‌فاکتور تازه بگیرید.',
    422:'اطلاعات برای انجام این عملیات کافی نیست.', 429:'درخواست قبلی هنوز در حال بررسی است.'
})[status] || 'خطا در ارتباط با سرور. دوباره تلاش کنید.';

async function api(action, params = {}, post = false, signal) {
    const url = new URL('/api/miniapp', location.origin);
    const options = { headers:{ Authorization:'Bearer '+token }, cache:'no-store', signal };
    if (post) {
        options.method = 'POST';
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify({ actions:action, ...params });
    } else {
        url.search = new URLSearchParams({ actions:action, ...params });
    }
    const response = await fetch(url, options);
    const data = await response.json().catch(() => null);
    if (!response.ok || !(data?.status === true || data?.success === true)) {
        const error = new Error(serverMessage(response.status));
        error.status = response.status;
        if (response.status < 500 && typeof data?.msg === 'string' && /[آ-ی]/.test(data.msg)) {
            error.message = data.msg.replace(/<[^>]*>/g, '').slice(0, 220);
        }
        throw error;
    }
    return data;
}

function notify(message) {
    const node = document.querySelector('#toast');
    node.textContent = message;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { node.textContent = ''; }, 4300);
}

function showTelegramBack() {
    if (canGoBack() || (['buy','pricing'].includes(route) && shop.step>0)) tg?.BackButton?.show?.();
    else tg?.BackButton?.hide?.();
}

function goBack() {
    if (purchasePending || !token) return;
    if (['buy','pricing'].includes(route) && shop.step>0) {
        shop.step = shop.custom&&shop.step===4 ? 2 : shop.step-1;
        loadPage();
        return;
    }
    navigate(trail.pop() || 'home',false);
}

function shell() {
    showTelegramBack();
    document.querySelector('#crumb').textContent = labels[route] || '';
    document.querySelector('#rail').innerHTML = `<div class="brand"><div class="mark">◈</div><div>نوروتونل<small>NURO TUNNEL</small></div></div><nav class="stack" aria-label="منوی اصلی">${mainNav.map(item => navButton(item)).join('')}</nav><button class="rail-help" data-action="go" data-value="help">💬 راهنما و پشتیبانی</button>`;
    document.querySelector('#mobile').innerHTML = mainNav.map(item => navButton(item,true)).join('');
}

function navigate(next, remember = true) {
    if (!token || purchasePending) return;
    if (isTab(next)) trail = [];
    else if (remember && next !== route) trail.push(route);
    route = next;
    page = 1;
    query = '';
    window.scrollTo(0,0);
    loadPage();
}

const serviceRow = item => `<div class="row"><div class="service-meta"><b>${esc(item.name || item.note || item.username)}</b><small class="muted">${esc(item.location || item.username)}${item.expires_at?' · '+esc(localDate(item.expires_at)):''}</small></div>${stateLabel(item)}${button('جزئیات','detail','',item.username)}</div>`;
const activityRows = items => items.length ? items.map(item => {
    const credit = item.direction === 'credit';
    const reason = reasons[item.source] || (String(item.source).includes('refund') ? 'برگشت وجه' : String(item.source).includes('wheel') ? 'گردونه شانس' : credit ? 'واریز کیف پول' : 'برداشت کیف پول');
    return `<div class="line row"><span>${reason}<br><small class="muted">${esc(item.created_at)}${item.reference?' · '+esc(item.reference):''}</small></span><b>${credit?'+':'−'} ${money(item.amount)}</b></div>`;
}).join('') : '<p>تراکنشی در این دسته ثبت نشده.</p>';
const pagination = more => page > 1 || more ? `<div class="service-actions">${page>1?button('⬅️ صفحهٔ قبل','page','','prev'):''}${more?button('➡️ صفحهٔ بعد','page','','next'):''}</div>` : '';

function emptyServices() {
    return `<section class="card empty-services"><span class="empty-icon" aria-hidden="true">📦</span>
        <div><h2>هنوز اشتراکی ندارید</h2><p class="muted">پس از خرید، جزئیات اتصال و اعتبار اینجا نمایش داده می‌شود.</p></div>
        ${button('مشاهدهٔ پلن‌ها','go','primary','buy')}</section>`;
}

function home() {
    const data = dashboard;
    return title('خانه')+
        `<section class="hero phase-hero"><div class="art" aria-hidden="true"><div class="orb"><div class="core">✦</div></div></div>
        <h2>اشتراک نوروتونل</h2><p>موقعیت، حجم و مدت اشتراک رو انتخاب کن.</p>
        <div class="hero-actions">${button('انتخاب پلن','go','primary','buy')}${button('مدیریت سرویس‌ها','go','ghost','services')}</div></section>
        ${currentOrder?`<div class="notice">${button('پیگیری سفارش','go','','orders')}</div>`:''}
        <div class="grid">${[['◈','موجودی کیف پول',money(data.balance)],['▰','اشتراک‌های قابل استفاده',f(data.counts.active)],['▤','کل اشتراک‌ها',f(data.counts.total)]].map(([icon,name,value])=>`<div class="card metric"><div class="card-head"><small>${name}</small><span class="icon" aria-hidden="true">${icon}</span></div><strong>${value}</strong></div>`).join('')}</div>
        <section class="card"><div class="card-head"><h2>اشتراک‌های اخیر</h2>${button('مشاهدهٔ همه','go','','services')}</div>
        <div class="list">${data.recent.map(serviceRow).join('')||'<p class="muted">هنوز اشتراکی ندارید.</p>'}</div></section>`;
}

function orderStorage() {
    const user=JSON.parse(new URLSearchParams(tg.initData).get('user')||'{}');
    return 'nuro-live-purchase:'+String(user.id||'telegram');
}
function draftKey() { return orderStorage()+':draft'; }
function saveOrder(order) {
    currentOrder=order;
    localStorage.setItem(orderStorage(),JSON.stringify(order));
}
async function orders(signal) {
    if (!currentOrder) return title('سفارش‌ها')+card('پیگیری سفارش','<p>سفارشی برای پیگیری در این دستگاه ثبت نشده است.</p>')+
        button('کیف پول و تراکنش‌ها','go','','wallet')+button('حساب من','go','','account');
    let data;
    try {
        data=(await api('purchase_status',{purchase_id:currentOrder.purchase_id},false,signal)).obj;
    } catch (error) {
        if (error.status!==404) throw error;
        return title('پیگیری سفارش')+card('ثبت سفارش تأیید نشد',
            `<p>می‌توانید همان درخواست را با همان شناسه دوباره ارسال کنید.</p>${currentOrder.country_id?button('ارسال دوباره','resume-purchase','primary'):''}`);
    }
    const names={paid:'سفارش تکمیل شد',failed:'پرداخت انجام نشد',checking:'در انتظار بررسی',processing:'در انتظار بررسی'};
    const hints={paid:'سرویس در پنل ثبت شد.',failed:'برای خرید دوباره، پیش‌فاکتور تازه بگیرید.',
        checking:'برای ادامه، نتیجهٔ بررسی سفارش را دریافت کنید.',processing:'اگر این وضعیت ادامه پیدا کرد، شناسه را برای پشتیبانی بفرستید.'};
    return title('سفارش‌ها')+card(names[data.state]||'پیگیری سفارش',
        `<p>${esc(hints[data.state])}</p><code class="code" dir="ltr">${esc(data.request_id)}</code>
        <div class="service-actions">${data.state==='paid'?button('مشاهدهٔ سرویس','detail','primary',data.service_username):data.state==='failed'?
        button('بازگشت به خرید','go','primary','buy'):`${button('بررسی دوباره','retry')}${data.state==='checking'&&currentOrder.country_id?button('بررسی و ادامه','resume-purchase'):''}`}</div>`)+
        button('کیف پول و تراکنش‌ها','go','','wallet')+button('حساب من','go','','account');
}

async function serviceList(signal) {
    const data = await api('invoices',{ page, limit:10, q:query },false,signal);
    if (!query && page===1 && !data.obj.length) return title('سرویس‌های من')+emptyServices();
    return title('سرویس‌های من')+
        `<form class="filters" id="search"><input class="field" type="search" name="q" value="${esc(query)}" maxlength="100" placeholder="نام کاربری سرویس" aria-label="جستجوی سرویس"><button class="btn">جستجو</button></form>
        <section class="card list">${data.obj.map(serviceRow).join('')||'<p>سرویسی با این مشخصات پیدا نشد.</p>'}
        ${query&&!data.obj.length?button('پاک‌کردن جستجو','clear-search'):''}</section>${pagination(page < Number(data.meta.totalPages))}`;
}

function connections(output) {
    const types = { link:'لینک اشتراک', config:'پیکربندی اتصال', file:'فایل اتصال', password:'رمز عبور' };
    return output.map((entry,i) => {
        if (!Object.hasOwn(types,entry.type)) return '';
        const values = (Array.isArray(entry.value) ? entry.value : [entry.value]).filter(value=>typeof value==='string'&&value!=='');
        if (!values.length) return '';
        return `<details class="accordion entry"><summary>${types[entry.type]}</summary>
            ${values.map((value,j)=>`<code class="code">${esc(value)}</code><div class="service-actions">
            ${button('📋 کپی','copy','',i+':'+j)}
            ${['link','config'].includes(entry.type)?button('نمایش QR','qr','',i+'-'+j):''}
            ${entry.type==='file'?button('⬇️ دانلود فایل','download','',i):''}</div><div class="qr-slot" id="qr-${i}-${j}"></div>`).join('')}</details>`;
    }).join('');
}
async function serviceDetail(signal) {
    const data = (await api('service',{username},false,signal)).obj;
    signal.throwIfAborted?.();
    detail = data;
    const total = Number(data.total_traffic_gb);
    const used = Number(data.used_traffic_gb);
    const meter = total > 0 ? `<div class="meter" role="progressbar" aria-label="ترافیک مصرف‌شده" aria-valuenow="${Math.min(used,total)}" aria-valuemax="${total}"><span style="--pct:${Math.max(0,Math.min(100,used/total*100))}%"></span></div>` : '';
    return title(data.product_name || data.username,data.location)+card('ترافیک و اعتبار',
        `<p>${stateLabel(data)} · ${esc(data.expiration_time)}</p><p>${f(used)} گیگابایت مصرف‌شده${total>0?' از '+f(total)+' گیگابایت':''}</p>${meter}
        <p class="muted">نام کاربری ${esc(data.username)} · آخرین اتصال ${esc(data.online_at||'—')}</p>
        <div class="service-actions">${chat('🔄 تمدید در ربات','service_renew',true)}${chat('📦 خرید حجم','service_extra')}${chat('⏳ افزایش مدت','service_time')}</div>`)+
        card('اطلاعات اتصال',connections(data.service_output || [])||'<p>اطلاعات اتصال برای این سرویس در دسترس نیست.</p>')+
        chat('📘 راهنمای اتصال در ربات','help');
}

async function wallet(signal) {
    const data = (await api('wallet_activity',{page,q:direction},false,signal)).obj;
    return title('کیف پول','اعتبار حساب و گردش تراکنش‌ها.')+
      card('موجودی قابل استفاده',`<p><strong>${money(dashboard.balance)}</strong></p>${chat('➕ شارژ کیف پول در ربات','fund',true)}`)+
      card('تاریخچه تراکنش‌ها',`<div class="filters">${[['all','همه'],['credit','واریز'],['debit','برداشت']].map(([key,label])=>button(label,'filter',direction===key?'primary':'',key)).join('')}</div>${activityRows(data.items)}${pagination(data.more)}`);
}
async function invite(signal) {
    if (!dashboard.invites_enabled) return title('دعوت دوستان')+card('دعوت دوستان','<p>این بخش فعلاً غیرفعال است.</p>');
    const data = (await api('invite_activity',{page},false,signal)).obj;
    return title('دعوت دوستان','لینک معرفی و تاریخچه پاداش‌ها.')+
        card('عملکرد من',`<p>${f(data.invites)} دعوت ثبت‌شده · ${f(data.purchases)} خرید موفق · ${money(data.rewards)} پاداش</p>
        ${dashboard.invite_link?`<code class="code">${esc(dashboard.invite_link)}</code><div class="service-actions">${button('کپی لینک','copy-invite')}</div>`:''}
        <div class="service-actions">${chat('دعوت دوستان در ربات','invite')}</div>`)+card('تاریخچه پاداش‌ها',activityRows(data.items)+pagination(data.more));
}
function partner() {
    const active = ['n','n2'].includes(dashboard.agent) && dashboard.partner_expiry;
    const remaining = secondsLeft(dashboard.partner_expiry);
    const renew = active && remaining > 0 && remaining <= 5*86400;
    return title('پنل نمایندگی','اعتبار، تعرفه همکاری و درخواست‌های نمایندگی.')+
        card(active ? (dashboard.agent==='n2'?'🤝 نمایندهٔ پیشرفته':'🤝 نمایندهٔ استاندارد') : 'وضعیت نمایندگی',
            `<p>${active?'اعتبار باقی‌مانده <b>'+f(Math.floor(remaining/86400))+' روز و '+f(Math.floor(remaining%86400/3600))+' ساعت</b> · پایان '+esc(localDate(dashboard.partner_expiry)):'برای ثبت یا پیگیری درخواست و فعال‌سازی، پنل نمایندگی را در ربات باز کنید.'}</p>
            ${renew?'<p class="notice">با تمدید پیش از انقضا، ۳۰ روز به اعتبار فعلی اضافه می‌شود.</p>':''}
            <div class="service-actions">${renew?chat('تمدید ۳۰روزه در ربات','partner_renew',true):''}
            ${active&&dashboard.agent==='n'?chat('درخواست ارتقا','upgrade'):''}${chat('بازکردن پنل در ربات','partner')}</div>`);
}

const choices = (items, format) => items.length ? `<div class="plans">${items.map((item,index)=>`<button type="button" class="pick" data-action="choose" data-value="${index}">${format(item)}</button>`).join('')}</div>` : '<p class="notice">گزینه‌ای برای این مرحله موجود نیست. به مرحلهٔ قبل برگردید.</p>';
const daysLabel = days => Number(days)>0 ? f(days)+' روز' : 'بر اساس حجم';
const trafficLabel = gb => Number(gb)>0 ? f(gb)+' گیگابایت' : 'نامحدود';
const shopParams = () => ({
    country_id: shop.selections.country?.id || '',
    ...(shop.selections.category?.id ? {category_id:shop.selections.category.id} : {})
});
async function storefront(signal) {
    const {step,selections,custom} = shop;
    let body;
    if (step === 0) {
        shop.options = (await api('countries',{},false,signal)).obj;
        body = choices(shop.options,p=>`<b>📍 ${esc(p.name)}</b>`);
    } else if (step === 1) {
        const categories = (await api('categories',shopParams(),false,signal)).obj;
        shop.options = [...categories.map(x=>({...x,custom:false})),...(selections.country.is_custom?[{name:'پلن سفارشی',custom:true}]:[])];
        body = choices(shop.options,p=>`<b>${esc(p.name)}</b>`);
        if (!shop.options.length) {
            shop.options = [{name:'همه پلن‌های این موقعیت',id:'',custom:false}];
            body = choices(shop.options,p=>esc(p.name));
        }
    } else if (step === 2 && !custom) {
        const result = await api('services',shopParams(),false,signal);
        signal.throwIfAborted?.();
        shop.plans = result.obj.filter(plan => plan.id && Number.isInteger(Number(plan.time_days)) && Number(plan.time_days) >= 0);
        const counts = new Map();
        for (const plan of shop.plans) {
            const days = Number(plan.time_days);
            counts.set(days, (counts.get(days) || 0) + 1);
        }
        shop.options = [...counts.keys()].sort((a,b)=>(a===0?Infinity:a)-(b===0?Infinity:b))
            .map(day=>({day,name:daysLabel(day),count:counts.get(day)}));
        body = shop.options.length ? choices(shop.options,p=>`<b>${esc(p.name)}</b><span>${f(p.count)} پلن قابل خرید</span>`)
            : card('پلن قابل خرید پیدا نشد', `<p>در دستهٔ انتخاب‌شده برای این موقعیت، پلنی برای حساب شما در دسترس نیست.</p>
              <div class="service-actions">${selections.category?.id?button('همهٔ پلن‌های این موقعیت','all-plans','primary'):''}
              ${selections.country.is_custom?button('ساخت پلن سفارشی','custom-fallback'):''}
              ${button('تغییر موقعیت','change-country')}</div>`);
    } else if (step === 3 && !custom) {
        shop.options = (shop.plans||[]).filter(plan=>Number(plan.time_days)===selections.duration.day);
        body = choices(shop.options,p=>`<b>${esc(p.name)}</b><span>${trafficLabel(p.traffic_gb)} · ${daysLabel(p.time_days)}</span><strong>${money(p.price)}</strong>`);
    } else if (step === 2 && custom) {
        const limits = (await api('custom_price',{...shopParams(),traffic_gb:0,time_days:0},false,signal)).obj;
        body = limits.payable_price===false ? '<p class="notice">پلن سفارشی برای این موقعیت در دسترس نیست.</p>' :
            `<form id="custom" class="stack card"><label>حجم (گیگابایت) <input class="field" type="number" name="gb" min="${Number(limits.traffic_min)}" max="${Number(limits.traffic_max)}" step="1" required></label>
            <label>مدت (روز) <input class="field" type="number" name="days" min="${Number(limits.time_min)}" max="${Number(limits.time_max)}" step="1" required></label>
            <button class="btn primary">محاسبه و ادامه</button></form>`;
    } else {
        const plan = selections.plan;
        const optionalFields = `<div class="stack spaced">
            ${selections.country.is_username ? '<label>نام کاربری دلخواه <input class="field" id="custom-username" maxlength="33" placeholder="با حروف لاتین"></label>' : ''}
            ${selections.country.is_note ? '<label>یادداشت سرویس <input class="field" id="custom-note" maxlength="100"></label>' : ''}</div>`;
        body = card('پیش‌فاکتور',`<div class="line row"><span>موقعیت</span><b>${esc(selections.country.name)}</b></div>
            <div class="line row"><span>حجم و مدت</span><b>${trafficLabel(plan.traffic_gb)} · ${daysLabel(plan.time_days)}</b></div>
            <div class="line row"><span>مبلغ</span><b>${money(plan.price)}</b></div><div class="line row"><span>موجودی فعلی</span><b>${money(dashboard.balance)}</b></div>
            ${Number(plan.price)>dashboard.balance?'<p class="notice">برای تکمیل خرید، ابتدا کیف پول را شارژ کنید.</p>':''}
            ${optionalFields}<div class="service-actions">${Number(plan.price)<=dashboard.balance?button('تأیید و پرداخت از کیف پول','purchase','primary'):''}
            ${chat('روش‌های پرداخت در ربات','fund',Number(plan.price)>dashboard.balance)}</div>
            <p class="muted">روش‌های فعال ربات می‌تواند شامل کریپتو، استارز و کارت‌به‌کارت باشد. پس از تأیید شارژ، پرداخت اشتراک از کیف پول انجام می‌شود.</p>`);

    }
    const headings = custom ? [[0,'موقعیت'],[1,'نوع سرویس'],[2,'حجم و مدت'],[4,'پیش‌فاکتور']]
        : [[0,'موقعیت'],[1,'نوع سرویس'],[2,'مدت'],[3,'پلن'],[4,'پیش‌فاکتور']];
    return title(labels[route],'اشتراک و مبلغ را پیش از پرداخت بررسی کنید.')+
        (route==='pricing'&&step===0?`<div class="service-actions page-card">${chat('نمایش تعرفه‌ها در ربات','pricing')}</div>`:'')+
        `<ol class="steps" aria-label="مراحل خرید">${headings.map(([stage,label],index)=>`<li class="step ${stage<step?'done':''}" ${stage===step?'aria-current="step"':''}><span>${stage<step?'✓':f(index+1)}</span>${label}</li>`).join('')}</ol>
        ${selections.country&&step>0?`<p class="selection">موقعیت انتخاب‌شده · <b>${esc(selections.country.name)}</b></p>`:''}`+body+
        (step>0?`<div class="service-actions">${button('↩️ مرحله قبل','shop-back')}</div>`:'');
}
async function auxiliary(signal) {
    switch (route) {
        case 'account': {
            const profile = (await api('user_info',{},false,signal)).obj;
            const name = dashboard.username || 'کاربر نوروتونل';
            return title('حساب من')+
                `<section class="card profile-card"><div class="profile-head">
                    <div class="profile-icon" aria-hidden="true">👤</div><div><h2 dir="auto">${esc(name)}</h2>
                    <span class="profile-tier">${esc(profile.group_type)}</span></div></div>
                    <dl class="profile-details"><div><dt>عضویت از</dt><dd>${esc(profile.time_join)}</dd></div>
                    <div><dt>اشتراک‌ها</dt><dd>${f(profile.count_order)}</dd></div>
                    <div><dt>پرداخت‌های موفق</dt><dd>${f(profile.count_payment)}</dd></div></dl></section>`;
        }
        case 'trial': return title('سرویس آزمایشی','پیش از خرید، اتصال را امتحان کنید.')+card('تست اتصال',
            dashboard.trial_available?'<p>موقعیت و شرایط فعال سرویس آزمایشی را در ربات انتخاب کنید.</p>'+chat('⚡ دریافت سرویس آزمایشی در ربات','trial',true):'<p>در حال حاضر سرویس آزمایشی برای حساب شما در دسترس نیست.</p>');
        case 'partner': return partner();
        case 'wheel': return title('گردونه شانس','شانس موجود، جایزه و تاریخچه در گردونهٔ ربات نمایش داده می‌شود.')+
            card('🎡 گردونه نوروتونل',`<div class="service-actions">${chat('بازکردن گردونه در ربات','wheel',true)}</div>`);
        case 'help': return title('راهنما و پشتیبانی','راهنمای اتصال، عیب‌یابی و ارتباط با پشتیبانی.')+
            card('مرکز آموزش',`<details class="accordion"><summary>📱 اتصال در موبایل</summary><p>لینک اشتراک را از جزئیات سرویس کپی کنید و در برنامهٔ سازگار وارد کنید.</p></details>
            <details class="accordion"><summary>💻 اتصال در دسکتاپ</summary><p>لینک یا فایل اتصال را از جزئیات سرویس بگیرید و در برنامهٔ سازگار وارد کنید.</p></details>
            <details class="accordion"><summary>🧰 رفع مشکل اتصال</summary><p>اعتبار، حجم باقی‌مانده و وضعیت سرویس را در مینی‌اپ بررسی کنید.</p></details>
            <div class="service-actions">${chat('📘 آموزش کامل در ربات','help')}${chat('💬 ارسال پیام به پشتیبانی','support',true)}</div>`);
    }
}

async function loadPage() {
    request?.abort();
    request = new AbortController();
    const {signal} = request;
    shell();
    view.setAttribute('aria-busy','true');
    view.innerHTML = title(labels[route])+'<p class="card busy" role="status">در حال بارگذاری…</p>';
    try {
        if (!dashboard || ['home','wallet','partner'].includes(route)) {
            dashboard = (await api('dashboard',{},false,signal)).obj;
        }
        const render = {home,orders,services:serviceList,detail:serviceDetail,wallet,invite,buy:storefront,pricing:storefront}[route] || auxiliary;
        const html = await render(signal);
        if (!signal.aborted) view.innerHTML = html + (['buy','pricing'].includes(route)&&shop.step>0?'':navigation());
    } catch (error) {
        if (!signal.aborted) view.innerHTML = title(labels[route])+card('بارگذاری انجام نشد',`<p>${esc(error.message)}</p>${button('تلاش مجدد','retry')}`)+navigation();
    } finally {
        if (!signal.aborted) view.removeAttribute('aria-busy');
    }
}

async function sendToBot(section, trigger) {
    if (botPending) return;
    botPending = true;
    trigger.disabled = true;
    try {
        if (section==='fund' && route==='buy' && shop.step===4 && shop.selections.plan) {
            localStorage.setItem(draftKey(),JSON.stringify({step:4,selections:shop.selections,options:[],custom:shop.custom}));
        }
        await api('bot_menu',{section,username},true);
        if (tg?.close && tg.initData) {
            tg.close();
        } else {
            notify('دکمهٔ ادامه در گفت‌وگوی ربات ارسال شد.');
        }
    } catch (error) {
        notify(error.message);
    } finally {
        botPending = false;
        trigger.disabled = false;
    }
}

async function purchase(trigger, resume = false) {
    if (purchasePending) return;
    let payload = currentOrder;
    if (!resume) {
        const customUsername = document.querySelector('#custom-username')?.value.trim();
        const customNote = document.querySelector('#custom-note')?.value.trim();
        if (customUsername && (!/^[a-z][a-z0-9_]{2,32}$/i.test(customUsername) || customUsername.endsWith('_'))) {
            notify('نام کاربری باید با حرف لاتین شروع شود و ۳ تا ۳۳ نویسه داشته باشد.');
            return;
        }
        const {country,plan} = shop.selections;
        payload = {
            purchase_id:crypto.randomUUID(), country_id:String(country.id), expected_price:Math.round(Number(plan.price)),
            ...(customUsername ? {custom_username:customUsername} : {}),
            ...(customNote ? {custom_note:customNote} : {}),
            ...(shop.custom ? {custom_service:{traffic_gb:plan.traffic_gb,time_days:plan.time_days}} : {service_id:String(plan.id)})
        };
    }
    if (!payload?.purchase_id) return;
    purchasePending = true;
    trigger.disabled = true;
    try {
        saveOrder(payload);
        localStorage.removeItem(draftKey());
        const {obj} = await api('purchase',payload,true);
        if (obj.request_id!==payload.purchase_id) saveOrder({purchase_id:obj.request_id});
        notify(obj.state==='paid'?'اشتراک ثبت شد.':'وضعیت سفارش را از بخش سفارش‌ها دنبال کنید.');
    } catch (error) {
        notify(error.message);
    } finally {
        purchasePending=false;
        trigger.disabled=false;
        dashboard=null;
        navigate('orders');
    }
}

const connectorValue = (i,j) => {
    const raw = detail?.service_output?.[Number(i)]?.value;
    return Array.isArray(raw) ? raw[Number(j)] : raw;
};
function downloadConfig(i) {
    const entry = detail?.service_output?.[Number(i)];
    if (!entry || entry.type!=='file' || typeof entry.value!=='string') return;
    const url = URL.createObjectURL(new Blob([entry.value],{type:'text/plain'}));
    const link = document.createElement('a');
    link.href = url;
    link.download = String(entry.filename || 'connection.conf').replace(/[^a-zA-Z0-9_.-]/g,'_');
    link.rel = 'noopener noreferrer';
    document.body.append(link);
    link.click();
    link.remove();
    setTimeout(()=>URL.revokeObjectURL(url),1000);
}

document.addEventListener('click',async event => {
    const trigger = event.target.closest('button[data-action]');
    if (!trigger) return;
    const {action,value} = trigger.dataset;
    if (action === 'login') { login(); return; }
    if (!token || purchasePending) return;
    if (action === 'go') {
        if (value === 'home') trail = [];
        if (['buy','pricing'].includes(value) && route!==value) shop={step:0,selections:{},options:[],custom:false};
        navigate(value,value!=='home');
    } else if (action==='back') navigate(trail.pop() || 'home',false);
    else if (action==='detail') { username=value; navigate('detail'); }
    else if (action==='clear-search') {query='';page=1;loadPage();}
    else if (action==='retry') loadPage();
    else if (action==='filter') { direction=value;page=1;loadPage(); }
    else if (action==='page') { page+=value==='next'?1:-1;loadPage(); }
    else if (action==='bot') await sendToBot(value,trigger);
    else if (action==='purchase') await purchase(trigger);
    else if (action==='resume-purchase') await purchase(trigger,true);
    else if (action==='shop-back') goBack();
    else if (action==='all-plans' || action==='custom-fallback') {
        shop.custom=action==='custom-fallback';
        shop.selections.category={id:'',custom:shop.custom};
        shop.step=2;
        loadPage();
    } else if (action==='change-country') {
        shop={step:0,selections:{},options:[],custom:false};
        loadPage();
    }
    else if (action==='choose' && ['buy','pricing'].includes(route)) {
        const option=shop.options[Number(value)];
        if (!option) return;
        const keys=['country','category','duration','plan'];
        shop.selections[keys[shop.step]]=option;
        if (shop.step===1) shop.custom=option.custom;
        if (shop.step===3) shop.selections.plan.price=Math.round(Number(option.price));
        shop.step++;
        loadPage();
    } else if (action==='copy' || action==='copy-invite') {
        try {
            await navigator.clipboard.writeText(action==='copy-invite'?dashboard.invite_link:connectorValue(...value.split(':')));
            notify('کپی شد.');
        } catch { notify('کپی خودکار ممکن نیست. متن را انتخاب کنید.'); }
    } else if (action==='qr') {
        const slot = document.querySelector('#qr-'+value);
        trigger.disabled=true;
        try {
            const data = (await api('service',{username,q:'qr-'+value})).obj;
            if (/^data:image\/png;base64,[a-zA-Z0-9+/=]+$/.test(data.image) && slot?.isConnected) {
                const image=document.createElement('img');
                image.className='qr';image.alt='QR اطلاعات اتصال همین سرویس';image.src=data.image;
                slot.replaceChildren(image);
            }
        } catch (error) { notify(error.message); }
        finally { trigger.disabled=false; }
    } else if (action==='download') downloadConfig(value);
});
document.addEventListener('submit',async event=>{
    const form=event.target;
    if (!['search','custom'].includes(form.id)) return;
    event.preventDefault();
    const fields = new FormData(form);
    if (form.id==='search') { query = String(fields.get('q')).trim();page=1;loadPage();return; }
    const trigger=form.querySelector('button');
    if (trigger.disabled) return;
    trigger.disabled=true;
    const currentShop=shop;
    const plan={traffic_gb:Number(fields.get('gb')),time_days:Number(fields.get('days'))};
    try {
        const quote=(await api('custom_price',{...shopParams(),...plan})).obj;
        if (shop!==currentShop || !['buy','pricing'].includes(route) || !form.isConnected) return;
        if (!Number.isInteger(quote.payable_price) || quote.payable_price<=0
            || plan.traffic_gb<quote.traffic_min || plan.traffic_gb>quote.traffic_max
            || plan.time_days<quote.time_min || plan.time_days>quote.time_max) {
            notify('حجم یا مدت در محدودهٔ مجاز نیست.');return;
        }
        shop.selections.plan={...plan,price:quote.payable_price};
        shop.step=4;
        loadPage();
    } catch(error) { notify(error.message); }
    finally { trigger.disabled=false; }
});

async function login() {
    if (!tg?.initData) {
        view.innerHTML=title('نوروتونل')+card('ورود از تلگرام','<p>برای مشاهدهٔ اطلاعات حساب، مینی‌اپ را از منوی ربات نوروتونل باز کنید.</p>');
        return;
    }
    view.innerHTML=title('نوروتونل')+'<p class="card busy" role="status">در حال ورود به حساب…</p>';
    try {
        const response=await fetch('/api/verify',{method:'POST',headers:{'Content-Type':'application/json'},
            body:JSON.stringify({initData:tg.initData}),cache:'no-store'});
        const data=await response.json();
        if (!response.ok || !data.status || typeof data.token!=='string') throw new Error(serverMessage(response.status));
        token=data.token;
        try {
            currentOrder=JSON.parse(localStorage.getItem(orderStorage()));
            const draft=JSON.parse(localStorage.getItem(draftKey()));
            if (route==='home' && draft?.step===4 && draft.selections?.plan && draft.selections?.country) {
                shop=draft;
                route='buy';
            }
        } catch { currentOrder=null; }
        await loadPage();
    } catch(error) {
        view.innerHTML=title('نوروتونل')+card('ورود انجام نشد',`<p>${esc(error.message)}</p>${button('تلاش مجدد','login')}`);
    }
}
const initial = location.pathname.match(/^\/app\/(buy|account|services)(?:\/([^/]+))?\/?$/);
if (initial) {
    route=initial[1];
    if (route==='services' && initial[2]) {
        try {
            username=decodeURIComponent(initial[2]);
            route='detail';
            trail=['services'];
        } catch { route='services'; }
    }
}
tg?.BackButton?.onClick?.(goBack);
tg?.ready?.();
tg?.expand?.();
login();

document.addEventListener('visibilitychange',()=>{
    if (!document.hidden && token && !purchasePending && ['home','buy','wallet','orders'].includes(route)) {
        dashboard=null;
        loadPage();
    }
});
