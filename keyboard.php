<?php

/**
 * NURO commerce presentation helpers.
 * Presentation-only: never changes product IDs, prices, limits or callbacks.
 */
function n5Countries(){
    static $table;
    return $table??=json_decode(<<<'ISO'
{
 "AW": {
  "fa": "آروبا",
  "en": "Aruba",
  "ru": "Аруба",
  "zh": "阿鲁巴"
 },
 "AF": {
  "fa": "افغانستان",
  "en": "Afghanistan",
  "ru": "Афганистан",
  "zh": "阿富汗"
 },
 "AO": {
  "fa": "آنگولا",
  "en": "Angola",
  "ru": "Ангола",
  "zh": "安哥拉"
 },
 "AI": {
  "fa": "آنگویلا",
  "en": "Anguilla",
  "ru": "Ангилья",
  "zh": "安圭拉"
 },
 "AX": {
  "fa": "جزایر آلاند",
  "en": "Åland Islands",
  "ru": "Аландские о-ва",
  "zh": "奥兰群岛"
 },
 "AL": {
  "fa": "آلبانی",
  "en": "Albania",
  "ru": "Албания",
  "zh": "阿尔巴尼亚"
 },
 "AD": {
  "fa": "آندورا",
  "en": "Andorra",
  "ru": "Андорра",
  "zh": "安道尔"
 },
 "AE": {
  "fa": "امارات",
  "en": "United Arab Emirates",
  "ru": "ОАЭ",
  "zh": "阿联酋",
  "aliases": [
   "امارات متحدهٔ عربی",
   "United Arab Emirates",
   "ОАЭ",
   "阿拉伯联合酋长国",
   "uae",
   "united arab emirates",
   "امارات",
   "الإمارات",
   "ae"
  ]
 },
 "AR": {
  "fa": "آرژانتین",
  "en": "Argentina",
  "ru": "Аргентина",
  "zh": "阿根廷"
 },
 "AM": {
  "fa": "ارمنستان",
  "en": "Armenia",
  "ru": "Армения",
  "zh": "亚美尼亚"
 },
 "AS": {
  "fa": "ساموآی امریکا",
  "en": "American Samoa",
  "ru": "Американское Самоа",
  "zh": "美属萨摩亚"
 },
 "AQ": {
  "fa": "جنوبگان",
  "en": "Antarctica",
  "ru": "Антарктида",
  "zh": "南极洲"
 },
 "TF": {
  "fa": "سرزمین‌های جنوبی فرانسه",
  "en": "French Southern Territories",
  "ru": "Французские Южные территории",
  "zh": "法属南部领地"
 },
 "AG": {
  "fa": "آنتیگوا و باربودا",
  "en": "Antigua & Barbuda",
  "ru": "Антигуа и Барбуда",
  "zh": "安提瓜和巴布达"
 },
 "AU": {
  "fa": "استرالیا",
  "en": "Australia",
  "ru": "Австралия",
  "zh": "澳大利亚"
 },
 "AT": {
  "fa": "اتریش",
  "en": "Austria",
  "ru": "Австрия",
  "zh": "奥地利",
  "aliases": [
   "اتریش",
   "Austria",
   "Австрия",
   "奥地利",
   "austria",
   "اتریش",
   "at"
  ]
 },
 "AZ": {
  "fa": "جمهوری آذربایجان",
  "en": "Azerbaijan",
  "ru": "Азербайджан",
  "zh": "阿塞拜疆"
 },
 "BI": {
  "fa": "بوروندی",
  "en": "Burundi",
  "ru": "Бурунди",
  "zh": "布隆迪"
 },
 "BE": {
  "fa": "بلژیک",
  "en": "Belgium",
  "ru": "Бельгия",
  "zh": "比利时"
 },
 "BJ": {
  "fa": "بنین",
  "en": "Benin",
  "ru": "Бенин",
  "zh": "贝宁"
 },
 "BQ": {
  "fa": "جزایر کارائیب هلند",
  "en": "Caribbean Netherlands",
  "ru": "Бонэйр, Синт-Эстатиус и Саба",
  "zh": "荷属加勒比区"
 },
 "BF": {
  "fa": "بورکینافاسو",
  "en": "Burkina Faso",
  "ru": "Буркина-Фасо",
  "zh": "布基纳法索"
 },
 "BD": {
  "fa": "بنگلادش",
  "en": "Bangladesh",
  "ru": "Бангладеш",
  "zh": "孟加拉国"
 },
 "BG": {
  "fa": "بلغارستان",
  "en": "Bulgaria",
  "ru": "Болгария",
  "zh": "保加利亚"
 },
 "BH": {
  "fa": "بحرین",
  "en": "Bahrain",
  "ru": "Бахрейн",
  "zh": "巴林"
 },
 "BS": {
  "fa": "باهاما",
  "en": "Bahamas",
  "ru": "Багамы",
  "zh": "巴哈马"
 },
 "BA": {
  "fa": "بوسنی و هرزگوین",
  "en": "Bosnia & Herzegovina",
  "ru": "Босния и Герцеговина",
  "zh": "波斯尼亚和黑塞哥维那"
 },
 "BL": {
  "fa": "سن بارتلمی",
  "en": "St. Barthélemy",
  "ru": "Сен-Бартелеми",
  "zh": "圣巴泰勒米"
 },
 "BY": {
  "fa": "بلاروس",
  "en": "Belarus",
  "ru": "Беларусь",
  "zh": "白俄罗斯"
 },
 "BZ": {
  "fa": "بلیز",
  "en": "Belize",
  "ru": "Белиз",
  "zh": "伯利兹"
 },
 "BM": {
  "fa": "برمودا",
  "en": "Bermuda",
  "ru": "Бермудские о-ва",
  "zh": "百慕大"
 },
 "BO": {
  "fa": "بولیوی",
  "en": "Bolivia",
  "ru": "Боливия",
  "zh": "玻利维亚"
 },
 "BR": {
  "fa": "برزیل",
  "en": "Brazil",
  "ru": "Бразилия",
  "zh": "巴西",
  "aliases": [
   "برزیل",
   "Brazil",
   "Бразилия",
   "巴西",
   "brazil",
   "برزیل",
   "br"
  ]
 },
 "BB": {
  "fa": "باربادوس",
  "en": "Barbados",
  "ru": "Барбадос",
  "zh": "巴巴多斯"
 },
 "BN": {
  "fa": "برونئی",
  "en": "Brunei",
  "ru": "Бруней",
  "zh": "文莱"
 },
 "BT": {
  "fa": "بوتان",
  "en": "Bhutan",
  "ru": "Бутан",
  "zh": "不丹"
 },
 "BV": {
  "fa": "جزیرهٔ بووه",
  "en": "Bouvet Island",
  "ru": "о-в Буве",
  "zh": "布韦岛"
 },
 "BW": {
  "fa": "بوتسوانا",
  "en": "Botswana",
  "ru": "Ботсвана",
  "zh": "博茨瓦纳"
 },
 "CF": {
  "fa": "جمهوری افریقای مرکزی",
  "en": "Central African Republic",
  "ru": "Центрально-Африканская Республика",
  "zh": "中非共和国"
 },
 "CA": {
  "fa": "کانادا",
  "en": "Canada",
  "ru": "Канада",
  "zh": "加拿大",
  "aliases": [
   "کانادا",
   "Canada",
   "Канада",
   "加拿大",
   "canada",
   "کانادا",
   "ca"
  ]
 },
 "CC": {
  "fa": "جزایر کوکوس",
  "en": "Cocos (Keeling) Islands",
  "ru": "Кокосовые о-ва",
  "zh": "科科斯（基林）群岛"
 },
 "CH": {
  "fa": "سوئیس",
  "en": "Switzerland",
  "ru": "Швейцария",
  "zh": "瑞士",
  "aliases": [
   "سوئیس",
   "Switzerland",
   "Швейцария",
   "瑞士",
   "switzerland",
   "سوئیس",
   "ch"
  ]
 },
 "CL": {
  "fa": "شیلی",
  "en": "Chile",
  "ru": "Чили",
  "zh": "智利"
 },
 "CN": {
  "fa": "چین",
  "en": "China",
  "ru": "Китай",
  "zh": "中国",
  "aliases": [
   "چین",
   "China",
   "Китай",
   "中国",
   "china",
   "چین",
   "cn"
  ]
 },
 "CI": {
  "fa": "ساحل عاج",
  "en": "Côte d’Ivoire",
  "ru": "Кот-д’Ивуар",
  "zh": "科特迪瓦"
 },
 "CM": {
  "fa": "کامرون",
  "en": "Cameroon",
  "ru": "Камерун",
  "zh": "喀麦隆"
 },
 "CD": {
  "fa": "کنگو - کینشاسا",
  "en": "Congo - Kinshasa",
  "ru": "Конго - Киншаса",
  "zh": "刚果（金）"
 },
 "CG": {
  "fa": "کنگو - برازویل",
  "en": "Congo - Brazzaville",
  "ru": "Конго - Браззавиль",
  "zh": "刚果（布）"
 },
 "CK": {
  "fa": "جزایر کوک",
  "en": "Cook Islands",
  "ru": "о-ва Кука",
  "zh": "库克群岛"
 },
 "CO": {
  "fa": "کلمبیا",
  "en": "Colombia",
  "ru": "Колумбия",
  "zh": "哥伦比亚"
 },
 "KM": {
  "fa": "کومور",
  "en": "Comoros",
  "ru": "Коморы",
  "zh": "科摩罗"
 },
 "CV": {
  "fa": "کیپ‌ورد",
  "en": "Cape Verde",
  "ru": "Кабо-Верде",
  "zh": "佛得角"
 },
 "CR": {
  "fa": "کاستاریکا",
  "en": "Costa Rica",
  "ru": "Коста-Рика",
  "zh": "哥斯达黎加"
 },
 "CU": {
  "fa": "کوبا",
  "en": "Cuba",
  "ru": "Куба",
  "zh": "古巴"
 },
 "CW": {
  "fa": "کوراسائو",
  "en": "Curaçao",
  "ru": "Кюрасао",
  "zh": "库拉索"
 },
 "CX": {
  "fa": "جزیرهٔ کریسمس",
  "en": "Christmas Island",
  "ru": "о-в Рождества",
  "zh": "圣诞岛"
 },
 "KY": {
  "fa": "جزایر کِیمن",
  "en": "Cayman Islands",
  "ru": "о-ва Кайман",
  "zh": "开曼群岛"
 },
 "CY": {
  "fa": "قبرس",
  "en": "Cyprus",
  "ru": "Кипр",
  "zh": "塞浦路斯"
 },
 "CZ": {
  "fa": "چک",
  "en": "Czechia",
  "ru": "Чехия",
  "zh": "捷克"
 },
 "DE": {
  "fa": "آلمان",
  "en": "Germany",
  "ru": "Германия",
  "zh": "德国",
  "aliases": [
   "آلمان",
   "Germany",
   "Германия",
   "德国",
   "germany",
   "آلمان",
   "deutschland",
   "de"
  ]
 },
 "DJ": {
  "fa": "جیبوتی",
  "en": "Djibouti",
  "ru": "Джибути",
  "zh": "吉布提"
 },
 "DM": {
  "fa": "دومینیکا",
  "en": "Dominica",
  "ru": "Доминика",
  "zh": "多米尼克"
 },
 "DK": {
  "fa": "دانمارک",
  "en": "Denmark",
  "ru": "Дания",
  "zh": "丹麦"
 },
 "DO": {
  "fa": "جمهوری دومینیکن",
  "en": "Dominican Republic",
  "ru": "Доминиканская Республика",
  "zh": "多米尼加共和国"
 },
 "DZ": {
  "fa": "الجزایر",
  "en": "Algeria",
  "ru": "Алжир",
  "zh": "阿尔及利亚"
 },
 "EC": {
  "fa": "اکوادور",
  "en": "Ecuador",
  "ru": "Эквадор",
  "zh": "厄瓜多尔"
 },
 "EG": {
  "fa": "مصر",
  "en": "Egypt",
  "ru": "Египет",
  "zh": "埃及"
 },
 "ER": {
  "fa": "اریتره",
  "en": "Eritrea",
  "ru": "Эритрея",
  "zh": "厄立特里亚"
 },
 "EH": {
  "fa": "صحرای غربی",
  "en": "Western Sahara",
  "ru": "Западная Сахара",
  "zh": "西撒哈拉"
 },
 "ES": {
  "fa": "اسپانیا",
  "en": "Spain",
  "ru": "Испания",
  "zh": "西班牙",
  "aliases": [
   "اسپانیا",
   "Spain",
   "Испания",
   "西班牙",
   "spain",
   "اسپانیا",
   "es"
  ]
 },
 "EE": {
  "fa": "استونی",
  "en": "Estonia",
  "ru": "Эстония",
  "zh": "爱沙尼亚"
 },
 "ET": {
  "fa": "اتیوپی",
  "en": "Ethiopia",
  "ru": "Эфиопия",
  "zh": "埃塞俄比亚"
 },
 "FI": {
  "fa": "فنلاند",
  "en": "Finland",
  "ru": "Финляндия",
  "zh": "芬兰",
  "aliases": [
   "فنلاند",
   "Finland",
   "Финляндия",
   "芬兰",
   "finland",
   "فنلاند",
   "fi"
  ]
 },
 "FJ": {
  "fa": "فیجی",
  "en": "Fiji",
  "ru": "Фиджи",
  "zh": "斐济"
 },
 "FK": {
  "fa": "جزایر فالکلند",
  "en": "Falkland Islands",
  "ru": "Фолклендские о-ва",
  "zh": "福克兰群岛"
 },
 "FR": {
  "fa": "فرانسه",
  "en": "France",
  "ru": "Франция",
  "zh": "法国",
  "aliases": [
   "فرانسه",
   "France",
   "Франция",
   "法国",
   "france",
   "فرانسه",
   "fr"
  ]
 },
 "FO": {
  "fa": "جزایر فارو",
  "en": "Faroe Islands",
  "ru": "Фарерские о-ва",
  "zh": "法罗群岛"
 },
 "FM": {
  "fa": "میکرونزی",
  "en": "Micronesia",
  "ru": "Федеративные Штаты Микронезии",
  "zh": "密克罗尼西亚"
 },
 "GA": {
  "fa": "گابن",
  "en": "Gabon",
  "ru": "Габон",
  "zh": "加蓬"
 },
 "GB": {
  "fa": "انگلستان",
  "en": "United Kingdom",
  "ru": "Великобритания",
  "zh": "英国",
  "aliases": [
   "بریتانیا",
   "United Kingdom",
   "Великобритания",
   "英国",
   "united kingdom",
   "great britain",
   "uk",
   "انگلستان",
   "بریتانیا"
  ]
 },
 "GE": {
  "fa": "گرجستان",
  "en": "Georgia",
  "ru": "Грузия",
  "zh": "格鲁吉亚"
 },
 "GG": {
  "fa": "گرنزی",
  "en": "Guernsey",
  "ru": "Гернси",
  "zh": "根西岛"
 },
 "GH": {
  "fa": "غنا",
  "en": "Ghana",
  "ru": "Гана",
  "zh": "加纳"
 },
 "GI": {
  "fa": "جبل‌الطارق",
  "en": "Gibraltar",
  "ru": "Гибралтар",
  "zh": "直布罗陀"
 },
 "GN": {
  "fa": "گینه",
  "en": "Guinea",
  "ru": "Гвинея",
  "zh": "几内亚"
 },
 "GP": {
  "fa": "گوادلوپ",
  "en": "Guadeloupe",
  "ru": "Гваделупа",
  "zh": "瓜德罗普"
 },
 "GM": {
  "fa": "گامبیا",
  "en": "Gambia",
  "ru": "Гамбия",
  "zh": "冈比亚"
 },
 "GW": {
  "fa": "گینهٔ بیسائو",
  "en": "Guinea-Bissau",
  "ru": "Гвинея-Бисау",
  "zh": "几内亚比绍"
 },
 "GQ": {
  "fa": "گینهٔ استوایی",
  "en": "Equatorial Guinea",
  "ru": "Экваториальная Гвинея",
  "zh": "赤道几内亚"
 },
 "GR": {
  "fa": "یونان",
  "en": "Greece",
  "ru": "Греция",
  "zh": "希腊"
 },
 "GD": {
  "fa": "گرنادا",
  "en": "Grenada",
  "ru": "Гренада",
  "zh": "格林纳达"
 },
 "GL": {
  "fa": "گرینلند",
  "en": "Greenland",
  "ru": "Гренландия",
  "zh": "格陵兰"
 },
 "GT": {
  "fa": "گواتمالا",
  "en": "Guatemala",
  "ru": "Гватемала",
  "zh": "危地马拉"
 },
 "GF": {
  "fa": "گویان فرانسه",
  "en": "French Guiana",
  "ru": "Французская Гвиана",
  "zh": "法属圭亚那"
 },
 "GU": {
  "fa": "گوام",
  "en": "Guam",
  "ru": "Гуам",
  "zh": "关岛"
 },
 "GY": {
  "fa": "گویان",
  "en": "Guyana",
  "ru": "Гайана",
  "zh": "圭亚那"
 },
 "HK": {
  "fa": "هنگ‌کنگ، منطقهٔ ویژهٔ اداری چین",
  "en": "Hong Kong SAR China",
  "ru": "Гонконг (САР)",
  "zh": "中国香港特别行政区"
 },
 "HM": {
  "fa": "هرد و جزایر مک‌دونالد",
  "en": "Heard & McDonald Islands",
  "ru": "о-ва Херд и Макдональд",
  "zh": "赫德岛和麦克唐纳群岛"
 },
 "HN": {
  "fa": "هندوراس",
  "en": "Honduras",
  "ru": "Гондурас",
  "zh": "洪都拉斯"
 },
 "HR": {
  "fa": "کرواسی",
  "en": "Croatia",
  "ru": "Хорватия",
  "zh": "克罗地亚"
 },
 "HT": {
  "fa": "هائیتی",
  "en": "Haiti",
  "ru": "Гаити",
  "zh": "海地"
 },
 "HU": {
  "fa": "مجارستان",
  "en": "Hungary",
  "ru": "Венгрия",
  "zh": "匈牙利"
 },
 "ID": {
  "fa": "اندونزی",
  "en": "Indonesia",
  "ru": "Индонезия",
  "zh": "印度尼西亚"
 },
 "IM": {
  "fa": "جزیرهٔ من",
  "en": "Isle of Man",
  "ru": "о-в Мэн",
  "zh": "马恩岛"
 },
 "IN": {
  "fa": "هند",
  "en": "India",
  "ru": "Индия",
  "zh": "印度",
  "aliases": [
   "هند",
   "India",
   "Индия",
   "印度",
   "india",
   "هند",
   "in"
  ]
 },
 "IO": {
  "fa": "قلمرو بریتانیا در اقیانوس هند",
  "en": "British Indian Ocean Territory",
  "ru": "Британская территория в Индийском океане",
  "zh": "英属印度洋领地"
 },
 "IE": {
  "fa": "ایرلند",
  "en": "Ireland",
  "ru": "Ирландия",
  "zh": "爱尔兰"
 },
 "IR": {
  "fa": "ایران",
  "en": "Iran",
  "ru": "Иран",
  "zh": "伊朗",
  "aliases": [
   "ایران",
   "Iran",
   "Иран",
   "伊朗",
   "iran",
   "ایران",
   "ir"
  ]
 },
 "IQ": {
  "fa": "عراق",
  "en": "Iraq",
  "ru": "Ирак",
  "zh": "伊拉克"
 },
 "IS": {
  "fa": "ایسلند",
  "en": "Iceland",
  "ru": "Исландия",
  "zh": "冰岛"
 },
 "IL": {
  "fa": "اسرائیل",
  "en": "Israel",
  "ru": "Израиль",
  "zh": "以色列"
 },
 "IT": {
  "fa": "ایتالیا",
  "en": "Italy",
  "ru": "Италия",
  "zh": "意大利",
  "aliases": [
   "ایتالیا",
   "Italy",
   "Италия",
   "意大利",
   "italy",
   "ایتالیا",
   "it"
  ]
 },
 "JM": {
  "fa": "جامائیکا",
  "en": "Jamaica",
  "ru": "Ямайка",
  "zh": "牙买加"
 },
 "JE": {
  "fa": "جرزی",
  "en": "Jersey",
  "ru": "Джерси",
  "zh": "泽西岛"
 },
 "JO": {
  "fa": "اردن",
  "en": "Jordan",
  "ru": "Иордания",
  "zh": "约旦"
 },
 "JP": {
  "fa": "ژاپن",
  "en": "Japan",
  "ru": "Япония",
  "zh": "日本",
  "aliases": [
   "ژاپن",
   "Japan",
   "Япония",
   "日本",
   "japan",
   "ژاپن",
   "jp"
  ]
 },
 "KZ": {
  "fa": "قزاقستان",
  "en": "Kazakhstan",
  "ru": "Казахстан",
  "zh": "哈萨克斯坦"
 },
 "KE": {
  "fa": "کنیا",
  "en": "Kenya",
  "ru": "Кения",
  "zh": "肯尼亚"
 },
 "KG": {
  "fa": "قرقیزستان",
  "en": "Kyrgyzstan",
  "ru": "Киргизия",
  "zh": "吉尔吉斯斯坦"
 },
 "KH": {
  "fa": "کامبوج",
  "en": "Cambodia",
  "ru": "Камбоджа",
  "zh": "柬埔寨"
 },
 "KI": {
  "fa": "کیریباتی",
  "en": "Kiribati",
  "ru": "Кирибати",
  "zh": "基里巴斯"
 },
 "KN": {
  "fa": "سنت کیتس و نویس",
  "en": "St. Kitts & Nevis",
  "ru": "Сент-Китс и Невис",
  "zh": "圣基茨和尼维斯"
 },
 "KR": {
  "fa": "کرهٔ جنوبی",
  "en": "South Korea",
  "ru": "Республика Корея",
  "zh": "韩国"
 },
 "KW": {
  "fa": "کویت",
  "en": "Kuwait",
  "ru": "Кувейт",
  "zh": "科威特"
 },
 "LA": {
  "fa": "لائوس",
  "en": "Laos",
  "ru": "Лаос",
  "zh": "老挝"
 },
 "LB": {
  "fa": "لبنان",
  "en": "Lebanon",
  "ru": "Ливан",
  "zh": "黎巴嫩"
 },
 "LR": {
  "fa": "لیبریا",
  "en": "Liberia",
  "ru": "Либерия",
  "zh": "利比里亚"
 },
 "LY": {
  "fa": "لیبی",
  "en": "Libya",
  "ru": "Ливия",
  "zh": "利比亚"
 },
 "LC": {
  "fa": "سنت لوسیا",
  "en": "St. Lucia",
  "ru": "Сент-Люсия",
  "zh": "圣卢西亚"
 },
 "LI": {
  "fa": "لیختن‌اشتاین",
  "en": "Liechtenstein",
  "ru": "Лихтенштейн",
  "zh": "列支敦士登"
 },
 "LK": {
  "fa": "سری‌لانکا",
  "en": "Sri Lanka",
  "ru": "Шри-Ланка",
  "zh": "斯里兰卡"
 },
 "LS": {
  "fa": "لسوتو",
  "en": "Lesotho",
  "ru": "Лесото",
  "zh": "莱索托"
 },
 "LT": {
  "fa": "لیتوانی",
  "en": "Lithuania",
  "ru": "Литва",
  "zh": "立陶宛"
 },
 "LU": {
  "fa": "لوکزامبورگ",
  "en": "Luxembourg",
  "ru": "Люксембург",
  "zh": "卢森堡"
 },
 "LV": {
  "fa": "لتونی",
  "en": "Latvia",
  "ru": "Латвия",
  "zh": "拉脱维亚"
 },
 "MO": {
  "fa": "ماکائو، منطقهٔ ویژهٔ اداری چین",
  "en": "Macao SAR China",
  "ru": "Макао (САР)",
  "zh": "中国澳门特别行政区"
 },
 "MF": {
  "fa": "سنت مارتین",
  "en": "St. Martin",
  "ru": "Сен-Мартен",
  "zh": "法属圣马丁"
 },
 "MA": {
  "fa": "مراکش",
  "en": "Morocco",
  "ru": "Марокко",
  "zh": "摩洛哥"
 },
 "MC": {
  "fa": "موناکو",
  "en": "Monaco",
  "ru": "Монако",
  "zh": "摩纳哥"
 },
 "MD": {
  "fa": "مولداوی",
  "en": "Moldova",
  "ru": "Молдова",
  "zh": "摩尔多瓦"
 },
 "MG": {
  "fa": "ماداگاسکار",
  "en": "Madagascar",
  "ru": "Мадагаскар",
  "zh": "马达加斯加"
 },
 "MV": {
  "fa": "مالدیو",
  "en": "Maldives",
  "ru": "Мальдивы",
  "zh": "马尔代夫"
 },
 "MX": {
  "fa": "مکزیک",
  "en": "Mexico",
  "ru": "Мексика",
  "zh": "墨西哥"
 },
 "MH": {
  "fa": "جزایر مارشال",
  "en": "Marshall Islands",
  "ru": "Маршалловы о-ва",
  "zh": "马绍尔群岛"
 },
 "MK": {
  "fa": "مقدونیهٔ شمالی",
  "en": "North Macedonia",
  "ru": "Северная Македония",
  "zh": "北马其顿"
 },
 "ML": {
  "fa": "مالی",
  "en": "Mali",
  "ru": "Мали",
  "zh": "马里"
 },
 "MT": {
  "fa": "مالت",
  "en": "Malta",
  "ru": "Мальта",
  "zh": "马耳他"
 },
 "MM": {
  "fa": "میانمار (برمه)",
  "en": "Myanmar (Burma)",
  "ru": "Мьянма (Бирма)",
  "zh": "缅甸"
 },
 "ME": {
  "fa": "مونته‌نگرو",
  "en": "Montenegro",
  "ru": "Черногория",
  "zh": "黑山"
 },
 "MN": {
  "fa": "مغولستان",
  "en": "Mongolia",
  "ru": "Монголия",
  "zh": "蒙古"
 },
 "MP": {
  "fa": "جزایر ماریانای شمالی",
  "en": "Northern Mariana Islands",
  "ru": "Северные Марианские о-ва",
  "zh": "北马里亚纳群岛"
 },
 "MZ": {
  "fa": "موزامبیک",
  "en": "Mozambique",
  "ru": "Мозамбик",
  "zh": "莫桑比克"
 },
 "MR": {
  "fa": "موریتانی",
  "en": "Mauritania",
  "ru": "Мавритания",
  "zh": "毛里塔尼亚"
 },
 "MS": {
  "fa": "مونت‌سرات",
  "en": "Montserrat",
  "ru": "Монтсеррат",
  "zh": "蒙特塞拉特"
 },
 "MQ": {
  "fa": "مارتینیک",
  "en": "Martinique",
  "ru": "Мартиника",
  "zh": "马提尼克"
 },
 "MU": {
  "fa": "موریس",
  "en": "Mauritius",
  "ru": "Маврикий",
  "zh": "毛里求斯"
 },
 "MW": {
  "fa": "مالاوی",
  "en": "Malawi",
  "ru": "Малави",
  "zh": "马拉维"
 },
 "MY": {
  "fa": "مالزی",
  "en": "Malaysia",
  "ru": "Малайзия",
  "zh": "马来西亚"
 },
 "YT": {
  "fa": "مایوت",
  "en": "Mayotte",
  "ru": "Майотта",
  "zh": "马约特"
 },
 "NA": {
  "fa": "نامیبیا",
  "en": "Namibia",
  "ru": "Намибия",
  "zh": "纳米比亚"
 },
 "NC": {
  "fa": "کالدونیای جدید",
  "en": "New Caledonia",
  "ru": "Новая Каледония",
  "zh": "新喀里多尼亚"
 },
 "NE": {
  "fa": "نیجر",
  "en": "Niger",
  "ru": "Нигер",
  "zh": "尼日尔"
 },
 "NF": {
  "fa": "جزیرهٔ نورفولک",
  "en": "Norfolk Island",
  "ru": "о-в Норфолк",
  "zh": "诺福克岛"
 },
 "NG": {
  "fa": "نیجریه",
  "en": "Nigeria",
  "ru": "Нигерия",
  "zh": "尼日利亚"
 },
 "NI": {
  "fa": "نیکاراگوئه",
  "en": "Nicaragua",
  "ru": "Никарагуа",
  "zh": "尼加拉瓜"
 },
 "NU": {
  "fa": "نیوئه",
  "en": "Niue",
  "ru": "Ниуэ",
  "zh": "纽埃"
 },
 "NL": {
  "fa": "هلند",
  "en": "Netherlands",
  "ru": "Нидерланды",
  "zh": "荷兰",
  "aliases": [
   "هلند",
   "Netherlands",
   "Нидерланды",
   "荷兰",
   "netherlands",
   "هلند",
   "holland",
   "nl"
  ]
 },
 "NO": {
  "fa": "نروژ",
  "en": "Norway",
  "ru": "Норвегия",
  "zh": "挪威",
  "aliases": [
   "نروژ",
   "Norway",
   "Норвегия",
   "挪威",
   "norway",
   "نروژ",
   "no"
  ]
 },
 "NP": {
  "fa": "نپال",
  "en": "Nepal",
  "ru": "Непал",
  "zh": "尼泊尔"
 },
 "NR": {
  "fa": "نائورو",
  "en": "Nauru",
  "ru": "Науру",
  "zh": "瑙鲁"
 },
 "NZ": {
  "fa": "نیوزیلند",
  "en": "New Zealand",
  "ru": "Новая Зеландия",
  "zh": "新西兰"
 },
 "OM": {
  "fa": "عمان",
  "en": "Oman",
  "ru": "Оман",
  "zh": "阿曼"
 },
 "PK": {
  "fa": "پاکستان",
  "en": "Pakistan",
  "ru": "Пакистан",
  "zh": "巴基斯坦"
 },
 "PA": {
  "fa": "پاناما",
  "en": "Panama",
  "ru": "Панама",
  "zh": "巴拿马"
 },
 "PN": {
  "fa": "جزایر پیت‌کرن",
  "en": "Pitcairn Islands",
  "ru": "о-ва Питкэрн",
  "zh": "皮特凯恩群岛"
 },
 "PE": {
  "fa": "پرو",
  "en": "Peru",
  "ru": "Перу",
  "zh": "秘鲁"
 },
 "PH": {
  "fa": "فیلیپین",
  "en": "Philippines",
  "ru": "Филиппины",
  "zh": "菲律宾"
 },
 "PW": {
  "fa": "پالائو",
  "en": "Palau",
  "ru": "Палау",
  "zh": "帕劳"
 },
 "PG": {
  "fa": "پاپوا گینهٔ نو",
  "en": "Papua New Guinea",
  "ru": "Папуа — Новая Гвинея",
  "zh": "巴布亚新几内亚"
 },
 "PL": {
  "fa": "لهستان",
  "en": "Poland",
  "ru": "Польша",
  "zh": "波兰",
  "aliases": [
   "لهستان",
   "Poland",
   "Польша",
   "波兰",
   "poland",
   "لهستان",
   "pl"
  ]
 },
 "PR": {
  "fa": "پورتوریکو",
  "en": "Puerto Rico",
  "ru": "Пуэрто-Рико",
  "zh": "波多黎各"
 },
 "KP": {
  "fa": "کرهٔ شمالی",
  "en": "North Korea",
  "ru": "КНДР",
  "zh": "朝鲜"
 },
 "PT": {
  "fa": "پرتغال",
  "en": "Portugal",
  "ru": "Португалия",
  "zh": "葡萄牙"
 },
 "PY": {
  "fa": "پاراگوئه",
  "en": "Paraguay",
  "ru": "Парагвай",
  "zh": "巴拉圭"
 },
 "PS": {
  "fa": "سرزمین‌های فلسطینی",
  "en": "Palestinian Territories",
  "ru": "Палестинские территории",
  "zh": "巴勒斯坦领土"
 },
 "PF": {
  "fa": "پلی‌نزی فرانسه",
  "en": "French Polynesia",
  "ru": "Французская Полинезия",
  "zh": "法属波利尼西亚"
 },
 "QA": {
  "fa": "قطر",
  "en": "Qatar",
  "ru": "Катар",
  "zh": "卡塔尔"
 },
 "RE": {
  "fa": "رئونیون",
  "en": "Réunion",
  "ru": "Реюньон",
  "zh": "留尼汪"
 },
 "RO": {
  "fa": "رومانی",
  "en": "Romania",
  "ru": "Румыния",
  "zh": "罗马尼亚"
 },
 "RU": {
  "fa": "روسیه",
  "en": "Russia",
  "ru": "Россия",
  "zh": "俄罗斯",
  "aliases": [
   "روسیه",
   "Russia",
   "Россия",
   "俄罗斯",
   "russia",
   "روسیه",
   "ru"
  ]
 },
 "RW": {
  "fa": "رواندا",
  "en": "Rwanda",
  "ru": "Руанда",
  "zh": "卢旺达"
 },
 "SA": {
  "fa": "عربستان سعودی",
  "en": "Saudi Arabia",
  "ru": "Саудовская Аравия",
  "zh": "沙特阿拉伯"
 },
 "SD": {
  "fa": "سودان",
  "en": "Sudan",
  "ru": "Судан",
  "zh": "苏丹"
 },
 "SN": {
  "fa": "سنگال",
  "en": "Senegal",
  "ru": "Сенегал",
  "zh": "塞内加尔"
 },
 "SG": {
  "fa": "سنگاپور",
  "en": "Singapore",
  "ru": "Сингапур",
  "zh": "新加坡",
  "aliases": [
   "سنگاپور",
   "Singapore",
   "Сингапур",
   "新加坡",
   "singapore",
   "سنگاپور",
   "sg"
  ]
 },
 "GS": {
  "fa": "جورجیای جنوبی و جزایر ساندویچ جنوبی",
  "en": "South Georgia & South Sandwich Islands",
  "ru": "Южная Георгия и Южные Сандвичевы о-ва",
  "zh": "南乔治亚和南桑威奇群岛"
 },
 "SH": {
  "fa": "سنت هلن",
  "en": "St. Helena",
  "ru": "о-в Св. Елены",
  "zh": "圣赫勒拿"
 },
 "SJ": {
  "fa": "سوالبارد و یان ماین",
  "en": "Svalbard & Jan Mayen",
  "ru": "Шпицберген и Ян-Майен",
  "zh": "斯瓦尔巴和扬马延"
 },
 "SB": {
  "fa": "جزایر سلیمان",
  "en": "Solomon Islands",
  "ru": "Соломоновы о-ва",
  "zh": "所罗门群岛"
 },
 "SL": {
  "fa": "سیرالئون",
  "en": "Sierra Leone",
  "ru": "Сьерра-Леоне",
  "zh": "塞拉利昂"
 },
 "SV": {
  "fa": "السالوادور",
  "en": "El Salvador",
  "ru": "Сальвадор",
  "zh": "萨尔瓦多"
 },
 "SM": {
  "fa": "سان‌مارینو",
  "en": "San Marino",
  "ru": "Сан-Марино",
  "zh": "圣马力诺"
 },
 "SO": {
  "fa": "سومالی",
  "en": "Somalia",
  "ru": "Сомали",
  "zh": "索马里"
 },
 "PM": {
  "fa": "سن پیر و میکلن",
  "en": "St. Pierre & Miquelon",
  "ru": "Сен-Пьер и Микелон",
  "zh": "圣皮埃尔和密克隆群岛"
 },
 "RS": {
  "fa": "صربستان",
  "en": "Serbia",
  "ru": "Сербия",
  "zh": "塞尔维亚"
 },
 "SS": {
  "fa": "سودان جنوبی",
  "en": "South Sudan",
  "ru": "Южный Судан",
  "zh": "南苏丹"
 },
 "ST": {
  "fa": "سائوتومه و پرینسیپ",
  "en": "São Tomé & Príncipe",
  "ru": "Сан-Томе и Принсипи",
  "zh": "圣多美和普林西比"
 },
 "SR": {
  "fa": "سورینام",
  "en": "Suriname",
  "ru": "Суринам",
  "zh": "苏里南"
 },
 "SK": {
  "fa": "اسلواکی",
  "en": "Slovakia",
  "ru": "Словакия",
  "zh": "斯洛伐克"
 },
 "SI": {
  "fa": "اسلوونی",
  "en": "Slovenia",
  "ru": "Словения",
  "zh": "斯洛文尼亚"
 },
 "SE": {
  "fa": "سوئد",
  "en": "Sweden",
  "ru": "Швеция",
  "zh": "瑞典",
  "aliases": [
   "سوئد",
   "Sweden",
   "Швеция",
   "瑞典",
   "sweden",
   "سوئد",
   "se"
  ]
 },
 "SZ": {
  "fa": "اسواتینی",
  "en": "Eswatini",
  "ru": "Эсватини",
  "zh": "斯威士兰"
 },
 "SX": {
  "fa": "سنت مارتن",
  "en": "Sint Maarten",
  "ru": "Синт-Мартен",
  "zh": "荷属圣马丁"
 },
 "SC": {
  "fa": "سیشل",
  "en": "Seychelles",
  "ru": "Сейшельские о-ва",
  "zh": "塞舌尔"
 },
 "SY": {
  "fa": "سوریه",
  "en": "Syria",
  "ru": "Сирия",
  "zh": "叙利亚"
 },
 "TC": {
  "fa": "جزایر تورکس و کایکوس",
  "en": "Turks & Caicos Islands",
  "ru": "Тёркс и Кайкос",
  "zh": "特克斯和凯科斯群岛"
 },
 "TD": {
  "fa": "چاد",
  "en": "Chad",
  "ru": "Чад",
  "zh": "乍得"
 },
 "TG": {
  "fa": "توگو",
  "en": "Togo",
  "ru": "Того",
  "zh": "多哥"
 },
 "TH": {
  "fa": "تایلند",
  "en": "Thailand",
  "ru": "Таиланд",
  "zh": "泰国"
 },
 "TJ": {
  "fa": "تاجیکستان",
  "en": "Tajikistan",
  "ru": "Таджикистан",
  "zh": "塔吉克斯坦"
 },
 "TK": {
  "fa": "توکلائو",
  "en": "Tokelau",
  "ru": "Токелау",
  "zh": "托克劳"
 },
 "TM": {
  "fa": "ترکمنستان",
  "en": "Turkmenistan",
  "ru": "Туркменистан",
  "zh": "土库曼斯坦"
 },
 "TL": {
  "fa": "تیمور-لسته",
  "en": "Timor-Leste",
  "ru": "Восточный Тимор",
  "zh": "东帝汶"
 },
 "TO": {
  "fa": "تونگا",
  "en": "Tonga",
  "ru": "Тонга",
  "zh": "汤加"
 },
 "TT": {
  "fa": "ترینیداد و توباگو",
  "en": "Trinidad & Tobago",
  "ru": "Тринидад и Тобаго",
  "zh": "特立尼达和多巴哥"
 },
 "TN": {
  "fa": "تونس",
  "en": "Tunisia",
  "ru": "Тунис",
  "zh": "突尼斯"
 },
 "TR": {
  "fa": "ترکیه",
  "en": "Turkey",
  "ru": "Турция",
  "zh": "土耳其",
  "aliases": [
   "ترکیه",
   "Türkiye",
   "Турция",
   "土耳其",
   "turkey",
   "ترکیه",
   "türkiye",
   "tr"
  ]
 },
 "TV": {
  "fa": "تووالو",
  "en": "Tuvalu",
  "ru": "Тувалу",
  "zh": "图瓦卢"
 },
 "TW": {
  "fa": "تایوان",
  "en": "Taiwan",
  "ru": "Тайвань",
  "zh": "台湾"
 },
 "TZ": {
  "fa": "تانزانیا",
  "en": "Tanzania",
  "ru": "Танзания",
  "zh": "坦桑尼亚"
 },
 "UG": {
  "fa": "اوگاندا",
  "en": "Uganda",
  "ru": "Уганда",
  "zh": "乌干达"
 },
 "UA": {
  "fa": "اوکراین",
  "en": "Ukraine",
  "ru": "Украина",
  "zh": "乌克兰",
  "aliases": [
   "اوکراین",
   "Ukraine",
   "Украина",
   "乌克兰",
   "ukraine",
   "اوکراین",
   "ua"
  ]
 },
 "UM": {
  "fa": "جزایر دورافتادهٔ ایالات متحده",
  "en": "U.S. Outlying Islands",
  "ru": "Внешние малые о-ва (США)",
  "zh": "美国本土外小岛屿"
 },
 "UY": {
  "fa": "اروگوئه",
  "en": "Uruguay",
  "ru": "Уругвай",
  "zh": "乌拉圭"
 },
 "US": {
  "fa": "آمریکا",
  "en": "United States",
  "ru": "США",
  "zh": "美国",
  "aliases": [
   "ایالات متحده",
   "United States",
   "Соединенные Штаты",
   "美国",
   "united states",
   "united states of america",
   "usa",
   "آمریکا",
   "us"
  ]
 },
 "UZ": {
  "fa": "ازبکستان",
  "en": "Uzbekistan",
  "ru": "Узбекистан",
  "zh": "乌兹别克斯坦"
 },
 "VA": {
  "fa": "واتیکان",
  "en": "Vatican City",
  "ru": "Ватикан",
  "zh": "梵蒂冈"
 },
 "VC": {
  "fa": "سنت وینسنت و گرنادین",
  "en": "St. Vincent & Grenadines",
  "ru": "Сент-Винсент и Гренадины",
  "zh": "圣文森特和格林纳丁斯"
 },
 "VE": {
  "fa": "ونزوئلا",
  "en": "Venezuela",
  "ru": "Венесуэла",
  "zh": "委内瑞拉"
 },
 "VG": {
  "fa": "جزایر ویرجین بریتانیا",
  "en": "British Virgin Islands",
  "ru": "Виргинские о-ва (Великобритания)",
  "zh": "英属维尔京群岛"
 },
 "VI": {
  "fa": "جزایر ویرجین ایالات متحده",
  "en": "U.S. Virgin Islands",
  "ru": "Виргинские о-ва (США)",
  "zh": "美属维尔京群岛"
 },
 "VN": {
  "fa": "ویتنام",
  "en": "Vietnam",
  "ru": "Вьетнам",
  "zh": "越南"
 },
 "VU": {
  "fa": "وانواتو",
  "en": "Vanuatu",
  "ru": "Вануату",
  "zh": "瓦努阿图"
 },
 "WF": {
  "fa": "والیس و فوتونا",
  "en": "Wallis & Futuna",
  "ru": "Уоллис и Футуна",
  "zh": "瓦利斯和富图纳"
 },
 "WS": {
  "fa": "ساموآ",
  "en": "Samoa",
  "ru": "Самоа",
  "zh": "萨摩亚"
 },
 "YE": {
  "fa": "یمن",
  "en": "Yemen",
  "ru": "Йемен",
  "zh": "也门"
 },
 "ZA": {
  "fa": "افریقای جنوبی",
  "en": "South Africa",
  "ru": "Южно-Африканская Республика",
  "zh": "南非"
 },
 "ZM": {
  "fa": "زامبیا",
  "en": "Zambia",
  "ru": "Замбия",
  "zh": "赞比亚"
 },
 "ZW": {
  "fa": "زیمبابوه",
  "en": "Zimbabwe",
  "ru": "Зимбабве",
  "zh": "津巴布韦"
 }
}
ISO,true,512,JSON_THROW_ON_ERROR);
}
function n5Country($input){
    static $lookup;
    if(!isset($lookup)){
        $lookup=[];
        foreach(n5Countries() as $code=>$row){
            foreach([$code,$row['fa'],$row['en'],$row['ru'],$row['zh'],...($row['aliases']??[])] as $word)
                $lookup[mb_strtolower($word,'UTF-8')]=$code;
        }
    }
    return $lookup[mb_strtolower(trim($input),'UTF-8')]??null;
}
function nuroCommerceCountryFlag(array $panel):string {
    $name=(string)($panel['name_panel']??'');
    foreach(['country_code','iso2','countryCode','country','country_name'] as $key){
        if($iso=n5Country((string)($panel[$key]??'')))break;
    }
    if(!$iso && preg_match('/[\x{1F1E6}-\x{1F1FF}]{2}/u',$name.($panel['flag']??''),$m))return $m[0];
    if(!$iso)$iso=n5Country($name);
    if(!$iso){
        $found=[];
        foreach(preg_split('/[\s\d_·|()\/-]+/u',$name) as $part){
            $c=n5Country($part);
            if($c && (mb_strlen($part)>2 || $part===$c))$found[$c]=1;
        }
        if(count($found)===1)$iso=array_key_first($found);
    }
    return $iso ? mb_chr(127397+ord($iso[0])).mb_chr(127397+ord($iso[1])) : '🌐';
}
function nuroCommerceCountryName(array $panel,string $lang='fa'):?string {
    $name=preg_replace('/^[\x{1F1E6}-\x{1F1FF}]{2}\s*/u','',trim($panel['name_panel']??''));
    return n5Countries()[n5Country($name)][$lang]??null;
}
if (!function_exists('nuroCommercePanelLabel')) {
    function nuroCommercePanelLabel(array $panel): string
    {
        $name = trim((string)($panel['name_panel'] ?? ''));
        if ($name === '') return '🌐';
        $flag = nuroCommerceCountryFlag($panel);
        $localized = nuroCommerceCountryName($panel, nuroUiLanguage());
        if ($localized !== null) {
            if (preg_match('/^[\x{1F1E6}-\x{1F1FF}]{2}/u', $name, $match)) $flag = $match[0];
            return $flag.' '.$localized;
        }
        // Keep an existing country flag and avoid adding it twice.
        if (preg_match('/[\x{1F1E6}-\x{1F1FF}]{2}/u', $name)) return $name;
        return $flag . ' ' . $name;
    }
}
function nuroShopDisplay(string $value, string $lang): string
{
    if (!in_array($lang, ['en','ru','zh'], true)) return $value;
    $clean = trim(str_replace(["‌","ي","ك"], ["","ی","ک"], $value));
    if (preg_match('/^اشتراک\s+حجمی\s+نورو\s*تونل$/uD', $clean)) {
        return ['en'=>'NuroTunnel data plan','ru'=>'Тариф NuroTunnel с лимитом трафика','zh'=>'NuroTunnel 流量套餐'][$lang];
    }
    $parts = preg_split('/\s*[|·•]\s*/u', $clean);
    $out = [];
    foreach ($parts as $part) {
        if (preg_match('/^([0-9۰-۹٠-٩.,٫]+)\s*(روزه?|گیگ(?:ابایت)?)$/uD', $part, $m)) {
            $units = str_starts_with($m[2], 'روز')
                ? ['en'=>$m[1]==='1'?'day':'days','ru'=>'дн.','zh'=>'天']
                : ['en'=>'GB','ru'=>'ГБ','zh'=>'GB'];
            $out[] = $m[1].' '.$units[$lang];
            continue;
        }
        $title = preg_replace('/^(?:نورو\s*تونل|NuroTunnel)(?:\s+|$)/iu', '', $part, 1, $brand);
        $country = nuroCommerceCountryName(['name_panel'=>$title], $lang);
        if ($country === null && (!$brand || $title !== '')) return $value;
        $out[] = trim(($brand ? 'NuroTunnel ' : '').$country);
    }
    return implode(' | ', $out);
}

function n5($fa,$en,$ru,$zh){
    return match(nuroUiLanguage()){'en'=>$en,'ru'=>$ru,'zh'=>$zh,default=>$fa};
}
function n5Flag($name){
    global $allPanelRows;
    foreach(($allPanelRows??[]) as $p)if($p['name_panel']===$name)return nuroCommerceCountryFlag($p);
    return nuroCommerceCountryFlag(['name_panel'=>$name]);
}
function n5Tier($p){
    $s=trim(($p['category']??'').' '.($p['name_product']??''));
    if(preg_match('/اقتصادی|\b(?:basic|economy)\b|эконом|基础/iu',$s))return 0;
    if(preg_match('/پری?میوم|پرمیوم|\b(?:premium|vip)\b|премиум|高级/iu',$s))return 2;
    if(preg_match('/حرفه.?ای|\b(?:pro|professional)\b|проф|专业/iu',$s))return 1;
    $gb=(float)($p['Volume_constraint']??0);
    return $gb<=0||$gb>30?2:($gb<=10?0:1);
}
function n5Payment($amount){
    $label=n5('مبلغ قابل پرداخت','Amount due','К оплате','应付');
    $currency=n5('تومان','toman','томан','托曼');
    return "💳 <b>$label: ".number_format($amount)." $currency</b>\n".n5('روش پرداخت را انتخاب کنید.','Choose a payment method.','Выберите способ оплаты.','请选择付款方式。');
}
function n7Num($s){
    return nuroUiLanguage()==='fa'?strtr($s,array_combine(str_split('0123456789,.'),preg_split('//u','۰۱۲۳۴۵۶۷۸۹٬٫',-1,PREG_SPLIT_NO_EMPTY))):$s;
}
function n16Header($stage){
    $steps=[n5('کشور','Country','Страна','地区'),n5('مدت','Duration','Срок','时长'),n5('حجم','Data','Объём','流量'),n5('پرداخت','Payment','Оплата','支付')];
    $steps[$stage-1]='<b>'.$steps[$stage-1].'</b>';
    $badge=match($GLOBALS['user']['agent']??'f'){
        'n'=>n5('💼 تعرفهٔ نمایندگی استاندارد فعال است','💼 Standard partner pricing active','💼 Действуют цены стандартного партнёра','💼 已使用标准代理价'),
        'n2'=>n5('👑 تعرفهٔ نمایندگی پیشرفته فعال است','👑 Advanced partner pricing active','👑 Действуют цены продвинутого партнёра','👑 已使用高级代理价'),
        default=>''
    };
    return ($badge!==''?"\n".$badge:'')."\n".implode('  ·  ',$steps);
}
function n16Offers($cards,&$tiers){
    $best=null;
    foreach($cards as $t=>$group){
        $sets=[];
        foreach($group as $i=>$p){
            if(($p['status_product']??'')==='disable'||$tiers[$t][$i][0]['callback_data']==='productsoldout')continue;
            if($t===1)$tiers[$t][$i][0]['style']='primary';
            $v=(float)($p['Volume_constraint']??0);
            $price=(float)($p['price_product']??0);
            if($v>0&&$price>0&&is_finite($v)&&is_finite($price)&&isset($p['Service_time']))
                $sets[$p['Service_time']][]=[$price/$v,$v,$i];
        }
        foreach($sets as $set){
            sort($set);
            [$rate,$vol,$idx]=$set[0];
            if(count($set)<2||$rate===$set[1][0])continue;
            foreach($set as [$ref,$small]){
                if($small>=$vol)continue;
                $pct=(int)floor(100*(1-$rate/$ref)+1e-9);
                if($pct>0&&$pct<100&&(!$best||$rate<$best[0]))$best=[$rate,$t,$idx,$vol,$small,$pct];
                break;
            }
        }
    }
    if(!$best)return '';
    [, $t,$i,$v,$s,$pct]=$best;
    $tiers[$t][$i][0]['style']='success';
    return "\n".n7Num(sprintf(n5('⭐ %s گیگ · هر گیگ %d٪ ارزان‌تر از پلن %s گیگ','⭐ %s GB · %d%% less per GB than %s GB','⭐ %s ГБ · за ГБ на %d%% дешевле, чем в пакете %s ГБ','⭐ %s GB · 每 GB 便宜 %d%%（相比 %s GB）'),$v,$pct,$s));
}
function n8Shop(){
    return "<b>💎 ".n5('فروشگاه نوروتونل','NuroTunnel Store','Магазин NuroTunnel','NuroTunnel 商店')."</b>".n16Header(1)."\n\n🌍 ".n5('موقعیت سرور خود را انتخاب کنید.','Select your server location.','Выберите расположение сервера.','请选择服务器位置。');
}
function n8Button($panel){
    $name=nuroCommerceCountryName($panel,nuroUiLanguage())??nuroUiPlain($panel['name_panel']);
    return nuroCommerceCountryFlag($panel).' '.n5('سرور '.$name,$name.' server','Сервер · '.$name,$name.'服务器');
}
function n7Server($location,$panel=null){
    global $allPanelRows;
    if(!$panel)foreach($allPanelRows??[] as $row)if($row['name_panel']===$location){$panel=$row;break;}
    $label=n8Button($panel??['name_panel'=>$location]);
    return '<b>'.(nuroUiLanguage()==='fa'?"\u{200F}":'').htmlspecialchars($label,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').' ┃ '.n5('نوروتونل','NuroTunnel','NuroTunnel','NuroTunnel').'</b>';
}
function n5Plan($p,$location,$summary=false,$compact=false,$sameDays=false,$sameTier=false){
    $tier=[n5('🌱 اقتصادی','🌱 Economy','🌱 Эконом','🌱 基础'),n5('⚡ حرفه‌ای','⚡ Pro','⚡ Профи','⚡ 专业'),n5('💎 پریمیوم','💎 Premium','💎 Премиум','💎 高级')][n5Tier($p)];
    $v=(float)($p['Volume_constraint']??0);$d=(int)($p['Service_time']??0);
    $volume=$v>0?rtrim(rtrim(number_format($v,4,'.',''),'0'),'.').n5(' گیگ',' GB',' ГБ',' GB'):n5('حجم نامحدود','Unlimited data','Безлимит','不限流量');
    $days=$d>0?$d.n5(' روز',$d===1?' day':' days',' дн.',' 天'):n5('بدون انقضا','No expiry','Бессрочно','永久');
    $price=number_format((float)($p['price_product']??0)).n5(' تومان',' toman',' томан',' 托曼');
    $title=preg_replace('/\s*[|·•]\s*[\d.,]+\s*(?:روز(?:ه)?|گیگ(?:ابایت)?|days?|gb|дн\.?|гб|天)(?=\s*[|·•]|\s*$)/iu','',trim($p['name_product']));
    $base=preg_replace('/^(?:نورو\s*تونل|NuroTunnel)\s*/iu','',$title);
    if($base===''||$base===$location||nuroCommerceCountryName(['name_panel'=>$base])!==null||
        preg_match('/^(اقتصادی|حرفه.?ای|پر[ی]?میوم|premium|pro|economy)$/iuD',$base))$title='';
    $label=$tier.($title!==''?' · '.$title:'');
    if($summary)return $label;
    if($compact){
        $prefix=$sameTier?'📦 ':['🌱 ','⚡ ','💎 '][n5Tier($p)];
        return $prefix.n7Num($volume).($sameDays?'':' · '.n7Num($days)).' ┃ '.n7Num($price);
    }
    return n5Flag($location).' '.$label.' | '.$volume.' | '.$days.' | '.$price;
}
function n6TrialSpecs($panel){
    $volume=number_format((int)$panel['val_usertest']);
    $hours=number_format((int)$panel['time_usertest']);
    return "📦 ".$volume.n5(' مگابایت',' MB',' МБ',' MB').'   ·   ⏱ '.$hours.n5(' ساعت',' h',' ч',' 小时');
}
function n5Trial(){
    return '<b>🚀 '.n5('اشتراک آزمایشی','Trial subscription','Пробная подписка','试用订阅').'</b>';
}
if (!function_exists('nuroCommercePlanLabel')) {
    function nuroCommercePlanLabel(array $plan, string $lang = 'fa', bool $includePrice = true): string
    {
        $lang = in_array($lang, ['fa', 'en', 'ru', 'zh'], true) ? $lang : 'fa';
        $name = trim((string)($plan['name_product'] ?? ''));
        $days = (int)($plan['Service_time'] ?? 0);
        $volume = (float)($plan['Volume_constraint'] ?? 0);

        // Older product titles may contain dimensions as separate fragments:
        // "days | 10 GB | NuroTunnel Germany". Keep the real product name only.
        $segments = preg_split('/\s*[|·•]\s*/u', $name) ?: [$name];
        $kept = [];
        foreach ($segments as $segment) {
            $segment = trim((string)$segment);
            if ($segment === '') continue;
            if (preg_match('/^(?:(?:\d+(?:[.,]\d+)?\s*)?(?:days?|روز(?:ه|ه‌ای)?|дн\.?|день|дня|дней|天)|(?:\d+(?:[.,]\d+)?\s*)?(?:gb|гб|گیگ(?:ابایت)?|g)|(?:unlimited|نامحدود|безлимит(?:ный)?|无限)(?:\s+(?:data|traffic|流量))?)$/iu', $segment)) {
                continue;
            }
            $segment = preg_replace('/\b\d+(?:[.,]\d+)?\s*(?:days?|gb|g)\b|\d+(?:[.,]\d+)?\s*(?:روز(?:ه|ه‌ای)?|گیگ(?:ابایت)?|гб|дн\.?|день|дня|дней|天)/iu', '', $segment);
            $segment = preg_replace('/(?:unlimited\s+(?:duration|data)|(?:بدون محدودیت زمانی|حجم نامحدود|نامحدود|безлимитный трафик|без ограничения срока|无限流量|不限时长))/iu', '', (string)$segment);
            $segment = trim((string)$segment, " \t\n\r\0\x0B-–—:：");
            if ($segment !== '') $kept[] = $segment;
        }
        $name = trim(implode(' · ', $kept));

        // Translate country names embedded in legacy plan titles.
        $name = nuroShopDisplay($name, $lang);
        $countryNames = [
            'ایران' => ['Iran', 'Иран', '伊朗'],
            'آلمان' => ['Germany', 'Германия', '德国'],
            'فرانسه' => ['France', 'Франция', '法国'],
            'هلند' => ['Netherlands', 'Нидерланды', '荷兰'],
            'ترکیه' => ['Turkey', 'Турция', '土耳其'],
            'روسیه' => ['Russia', 'Россия', '俄罗斯'],
            'آمریکا' => ['United States', 'США', '美国'],
            'انگلستان' => ['United Kingdom', 'Великобритания', '英国'],
            'بریتانیا' => ['United Kingdom', 'Великобритания', '英国'],
            'کانادا' => ['Canada', 'Канада', '加拿大'],
            'فنلاند' => ['Finland', 'Финляндия', '芬兰'],
            'ایتالیا' => ['Italy', 'Италия', '意大利'],
            'لهستان' => ['Poland', 'Польша', '波兰'],
            'سوئد' => ['Sweden', 'Швеция', '瑞典'],
            'چین' => ['China', 'Китай', '中国'],
            'امارات' => ['United Arab Emirates', 'ОАЭ', '阿联酋'],
            'ژاپن' => ['Japan', 'Япония', '日本'],
            'سنگاپور' => ['Singapore', 'Сингапур', '新加坡'],
            'اوکراین' => ['Ukraine', 'Украина', '乌克兰'],
            'نروژ' => ['Norway', 'Норвегия', '挪威'],
            'سوئیس' => ['Switzerland', 'Швейцария', '瑞士'],
            'اتریش' => ['Austria', 'Австрия', '奥地利'],
            'اسپانیا' => ['Spain', 'Испания', '西班牙'],
            'برزیل' => ['Brazil', 'Бразилия', '巴西'],
            'هند' => ['India', 'Индия', '印度'],
        ];
        $langIndex = ['en' => 0, 'ru' => 1, 'zh' => 2][$lang] ?? null;
        if ($langIndex !== null && $name !== '') {
            foreach ($countryNames as $faName => $translations) {
                $name = preg_replace('/' . preg_quote($faName, '/') . '/u', $translations[$langIndex], $name);
            }
        }

        if ($name === '') {
            $name = $lang === 'fa' ? 'اشتراک نوروتونل'
                : ($lang === 'ru' ? 'Подписка NuroTunnel'
                : ($lang === 'zh' ? 'NuroTunnel 订阅' : 'NuroTunnel plan'));
        }

        $duration = $days > 0
            ? ($lang === 'fa' ? number_format($days) . ' روز'
                : ($lang === 'ru' ? number_format($days) . ' дн.'
                : ($lang === 'zh' ? number_format($days) . ' 天' : number_format($days) . ' days')))
            : ($lang === 'fa' ? 'بدون محدودیت زمانی'
                : ($lang === 'ru' ? 'Без ограничения срока'
                : ($lang === 'zh' ? '不限时长' : 'Unlimited duration')));

        $volumeText = $volume > 0
            ? (rtrim(rtrim(number_format($volume, 2, '.', ''), '0'), '.') .
                ($lang === 'fa' ? ' گیگابایت' : ($lang === 'ru' ? ' ГБ' : ' GB')))
            : ($lang === 'fa' ? 'حجم نامحدود'
                : ($lang === 'ru' ? 'Безлимитный трафик'
                : ($lang === 'zh' ? '无限流量' : 'Unlimited data')));

        $parts = [$name, '🗓 ' . $duration, '📊 ' . $volumeText];
        if ($includePrice && isset($plan['price_product']) && is_numeric($plan['price_product'])) {
            $price = number_format((float)$plan['price_product']);
            $unit = $lang === 'fa' ? ' تومان' : ' toman';
            $parts[] = '💳 ' . $price . $unit;
        }
        return implode('  |  ', $parts);
    }
}

require_once 'config.php';
$setting = config_all('setting');
$textbotlang = languagechange();
//-----------------------------[  text panel  ]-------------------------------
$adminrulecheck = select("admin", "*", "id_admin", $from_id, "select");
$admin_idss = $adminrulecheck ? 1 : 0;
if (!$adminrulecheck) {
    $adminrulecheck = array(
        'rule' => '',
    );
}
$users = select("user", "*", "id", $from_id, "select");
if (is_array($users) && in_array($users['agent'] ?? '', ['n','n2'], true)) {
    require_once __DIR__.'/nuro_agent3b.php';
    $users = nxSyncMembership($users);
}

if ($users == false) {
    $users = array();
    $users = array(
        'step' => '',
        'agent' => '',
        'limit_usertest' => '',
        'Processing_value' => '',
        'Processing_value_four' => '',
        'cardpayment' => ""
    );
}

// Use the translated wheel label so reply buttons keep their route.
function nuroWheelDecorateRows(array $rows): array {
    global $textbotlang;
    $target = (string)($textbotlang['textbot']['wheelLuck'] ?? '');
    $strip = static function (string $value): string {
        $value = preg_replace('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}]/u', '', $value);
        return trim(preg_replace('/\s+/u', ' ', (string)$value));
    };
    $targetClean = $strip($target);
    foreach ($rows as &$row) {
        if (!is_array($row)) continue;
        foreach ($row as &$button) {
            if (!is_array($button) || !isset($button['text'])) continue;
            $isWheel = (($button['callback_data'] ?? '') === 'wheel_luck')
                || ((string)$button['text'] === 'text_wheel_luck')
                || ($targetClean !== '' && $strip((string)$button['text']) === $targetClean);
            if ($isWheel) {
                $button['text'] = $target !== '' ? $target : '🎡 گردونه شانس';
                unset($button['icon_custom_emoji_id']);
            }
        }
        unset($button);
    }
    unset($row);
    return $rows;
}
function n5MainKeyboard($textbotlang,$setting,$users,$admin_idss){
$replacements = [
    'text_usertest' => $textbotlang['textbot']['userTest'],
    'text_Purchased_services' => $textbotlang['textbot']['purchasedServices'],
    'text_support' => $textbotlang['textbot']['support'],
    'text_help' => $textbotlang['textbot']['help'],
    'accountwallet' => $textbotlang['textbot']['accountWallet'],
    'text_sell' => $textbotlang['textbot']['sell'],
    'text_Tariff_list' => $textbotlang['textbot']['tariffList'],
    'text_affiliates' => $textbotlang['textbot']['affiliates'],
    'text_wheel_luck' => $textbotlang['textbot']['wheelLuck'],
    'text_extend' => $textbotlang['textbot']['extend'],
    'text_agentpanel' => $textbotlang['textbot']['agentPanel'],
    'text_requestagent' => $textbotlang['textbot']['requestAgent']
];
$temp_addtional_key = [];
$keyboardLayout = json_decode($setting['keyboardmain'], true);
$keyboardRows = [];
if (is_array($keyboardLayout) && isset($keyboardLayout['keyboard']) && is_array($keyboardLayout['keyboard'])) {
    $keyboardRows = $keyboardLayout['keyboard'];
}

$agentPanelAllowed = $users['agent'] != "f";
$agentRequestAllowed = $users['agent'] == "f";
if (!empty($keyboardRows)) {
    $allowed_btn_styles = ['primary', 'success', 'danger'];
    foreach ($keyboardRows as $kb_r => $kb_row) {
        if (!is_array($kb_row)) {
            continue;
        }
        foreach ($kb_row as $kb_c => $kb_btn) {
            if (!is_array($kb_btn)) {
                continue;
            }
            if (isset($kb_btn['style']) && !in_array($kb_btn['style'], $allowed_btn_styles, true)) {
                unset($keyboardRows[$kb_r][$kb_c]['style']);
            }
            $kb_text = isset($kb_btn['text']) ? $kb_btn['text'] : '';
            if (!isset($keyboardRows[$kb_r][$kb_c]['style'])) {
                $nuroStyles = ['text_sell' => 'success', 'text_extend' => 'primary', 'text_Purchased_services' => 'primary'];
                if (isset($nuroStyles[$kb_text])) $keyboardRows[$kb_r][$kb_c]['style'] = $nuroStyles[$kb_text];
            }
            if (($kb_text === "text_agentpanel" && !$agentPanelAllowed) || ($kb_text === "text_requestagent" && !$agentRequestAllowed)) {
                unset($keyboardRows[$kb_r][$kb_c]);
            }
        }
        $keyboardRows[$kb_r] = array_values($keyboardRows[$kb_r]);
        if (empty($keyboardRows[$kb_r])) {
            unset($keyboardRows[$kb_r]);
        }
    }
    $keyboardRows = array_values($keyboardRows);
}

if ($setting['inlinebtnmain'] == "oninline" && !empty($keyboardRows)) {
    $trace_keyboard = $keyboardRows;
    foreach ($trace_keyboard as $key => $callback_set) {
        foreach ($callback_set as $keyboard_key => $keyboard) {
            if ($keyboard['text'] == "text_sell") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "buy";
            }
            if ($keyboard['text'] == "accountwallet") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "account";
            }
            if ($keyboard['text'] == "text_Tariff_list") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "Tariff_list";
            }
            if ($keyboard['text'] == "text_wheel_luck") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "wheel_luck";
            }
            if ($keyboard['text'] == "text_affiliates") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "affiliatesbtn";
            }
            if ($keyboard['text'] == "text_extend") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "extendbtn";
            }
            if ($keyboard['text'] == "text_support") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "supportbtns";
            }
            if ($keyboard['text'] == "text_Purchased_services") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "backorder";
            }
            if ($keyboard['text'] == "text_help") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "helpbtns";
            }
            if ($keyboard['text'] == "text_usertest") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "usertestbtn";
            }
            if ($keyboard['text'] == "text_agentpanel") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "agentpanel";
            }
            if ($keyboard['text'] == "text_requestagent") {
                $trace_keyboard[$key][$keyboard_key]['callback_data'] = "requestagent";
            }
        }
    }
    if ($admin_idss != 0) {
        $temp_addtional_key[] = ['text' => $textbotlang['Admin']['panelAdmin'], 'callback_data' => "admin"];
    }
    $keyboard = ['inline_keyboard' => []];
    $keyboardcustom = $trace_keyboard;
    $keyboardcustom = applyKeyboardLabels($keyboardcustom, $replacements);
    $keyboardcustom = nuroWheelDecorateRows($keyboardcustom);
    if (!empty($temp_addtional_key)) $keyboardcustom[] = $temp_addtional_key;
    $keyboard['inline_keyboard'] = $keyboardcustom;
    $keyboard = json_encode($keyboard);
} else {
    if ($admin_idss != 0) {
        $temp_addtional_key[] = ['text' => $textbotlang['Admin']['panelAdmin']];
    }
    $keyboard = ['keyboard' => [], 'resize_keyboard' => true];
    $keyboardcustom = $keyboardRows;
    $keyboardcustom = applyKeyboardLabels($keyboardcustom, $replacements);
    $keyboardcustom = nuroWheelDecorateRows($keyboardcustom);
    if (!empty($temp_addtional_key)) $keyboardcustom[] = $temp_addtional_key;
    $keyboard['keyboard'] = $keyboardcustom;
    $keyboard = json_encode($keyboard);
}
    return $keyboard;
}
$keyboard=n5MainKeyboard($textbotlang,$setting,$users,$admin_idss);

$keyboardPanel = json_encode([
    'inline_keyboard' => [
        [
            ['text' => '📜 تاریخچه کیف پول', 'callback_data' => 'wallet_history'],
            ['text' => $textbotlang['textbot']['discount'], 'callback_data' => "Discount"],
            ['text' => $textbotlang['textbot']['addBalance'], 'callback_data' => "Add_Balance"]
        ],
        [
            ['text' => $textbotlang['language']['changeButton'], 'callback_data' => "ّchange_language"],
        ],
        [['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"]],
    ],
    'resize_keyboard' => true
]);
function nuroAdminMenuActions(array $lang): array
{
    return [
        ['📊 آمار ربات', $lang['Admin']['Status']['btn'], 'primary'],
        ['🎡 مدیریت گردونه', 'مدیریت گردونه شانس', null],
        ['👤 مدیریت کاربران', $lang['Admin']['btnKeyboard']['manageUser'], 'primary'],
        ['🛍 فروشگاه', $lang['keyboard']['shopSettings'], null],
        ['🖥 مدیریت پنل‌ها', $lang['Admin']['btnKeyboard']['managementPanel'], null],
        ['➕ افزودن پنل', $lang['Admin']['btnKeyboard']['addPanel'], null],
        ['💳 امور مالی', $lang['keyboard']['financial'], null],
        ['🧾 بررسی رسیدها', $lang['keyboard']['pendingReceipts'], 'primary'],
        ['💬 مدیریت پشتیبانی', $lang['keyboard']['supportSection'], null],
        ['📚 مدیریت آموزش', $lang['keyboard']['educationSection'], null],
        ['⚙️ تنظیمات عمومی', $lang['keyboard']['generalSettings'], null],
        ['🕒 وضعیت کرون‌ها', $lang['keyboard']['cronStatus'], null],
        ['⏳ قیمت زمان', $lang['keyboard']['quickSetTimePrice'], null],
        ['📦 قیمت حجم', $lang['keyboard']['quickSetVolumePrice'], null],
        ['✏️ متن‌های ربات', $lang['bottext']['open_button'], null],
        ['🚪 خروج از مدیریت', $lang['users']['backbtn'], null],
    ];
}
function nuroAdminKeyboard(array $lang, string $locale, string $role): ?string
{
    $exit = ['text' => $lang['users']['backbtn']];
    $user = ['text' => $lang['Admin']['btnKeyboard']['manageUser']];
    $rows = match ($role) {
        'administrator' => array_chunk(array_map(static function (array $action) use ($locale): array {
            [$label,$original,$style] = $action;
            return ['text' => $locale === 'fa' ? $label : $original] + ($style ? ['style'=>$style] : []);
        }, nuroAdminMenuActions($lang)), 2),
        'Seller' => [[['text'=>$lang['Admin']['Status']['btn']], $user], [$exit]],
        'support' => [[$user, $exit]],
        default => null,
    };
    return $rows === null ? null : json_encode(['keyboard'=>$rows,'resize_keyboard'=>true], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

function nuroAdminNavigation(?string $parent = null): array
{
    $home = ['text'=>'🏠 منوی اصلی','callback_data'=>'nuro_admin_home'];
    return $parent === null ? [$home] : [['text'=>'↩️ صفحه قبل','callback_data'=>$parent], $home];
}

$keyboardadmin = nuroAdminKeyboard($textbotlang, $user['lang'] ?? 'fa', $adminrulecheck['rule'] ?? '');
$CartManage = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['setCardNumber'], 'callback_data' => "paygwopt-setCardNumber"], ['text' => $textbotlang['keyboard']['deleteCardNumber'], 'callback_data' => "paygwopt-deleteCardNumber"]],
        [['text' => $textbotlang['keyboard']['supportId'], 'callback_data' => "paygwopt-supportId"], ['text' => $textbotlang['keyboard']['offlineGatewayPv'], 'callback_data' => "paygwopt-offlineGatewayPv"]],
        [['text' => $textbotlang['keyboard']['disableShowCard'], 'callback_data' => "paygwopt-disableShowCard"], ['text' => $textbotlang['keyboard']['enableShowCard'], 'callback_data' => "paygwopt-enableShowCard"]],
        [['text' => $textbotlang['keyboard']['groupShowCard'], 'callback_data' => "paygwopt-groupShowCard"]],
        [['text' => $textbotlang['keyboard']['exportActiveCardUsers'], 'callback_data' => "paygwopt-exportActiveCardUsers"]],
        [['text' => $textbotlang['keyboard']['cashbackCartToCart'], 'callback_data' => "paygwopt-cashbackCartToCart"]],
        [['text' => $textbotlang['keyboard']['showCartAfterFirstPay'], 'callback_data' => "paygwopt-showCartAfterFirstPay"]],
        [['text' => $textbotlang['keyboard']['minAmountCartToCart'], 'callback_data' => "paygwopt-minAmountCartToCart"], ['text' => $textbotlang['keyboard']['maxAmountCartToCart'], 'callback_data' => "paygwopt-maxAmountCartToCart"]],
        [['text' => $textbotlang['keyboard']['setEducationCartToCart'], 'callback_data' => "paygwopt-setEducationCartToCart"]],
        [['text' => $textbotlang['keyboard']['autoConfirmNoCheck'], 'callback_data' => "paygwopt-autoConfirmNoCheck"]],
        [['text' => $textbotlang['keyboard']['excludeUserAutoConfirm'], 'callback_data' => "paygwopt-excludeUserAutoConfirm"]],
        [['text' => $textbotlang['keyboard']['autoConfirmNoCheckTime'], 'callback_data' => "paygwopt-autoConfirmNoCheckTime"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$trnado = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['apiT'], 'callback_data' => "paygwopt-apiT"]],
        [['text' => $textbotlang['keyboard']['cashbackIranPay2'], 'callback_data' => "paygwopt-cashbackIranPay2"]],
        [['text' => $textbotlang['keyboard']['feeStatusIranPay2'], 'callback_data' => "paygwopt-feeStatusIranPay2"], ['text' => $textbotlang['keyboard']['feeAmountIranPay2'], 'callback_data' => "paygwopt-feeAmountIranPay2"]],
        [['text' => $textbotlang['keyboard']['minAmountIranPay2'], 'callback_data' => "paygwopt-minAmountIranPay2"], ['text' => $textbotlang['keyboard']['maxAmountIranPay2'], 'callback_data' => "paygwopt-maxAmountIranPay2"]],
        [['text' => $textbotlang['keyboard']['setEducationIranPay2'], 'callback_data' => "paygwopt-setEducationIranPay2"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$keyboardzarinpal = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['zarinPalMerchant'], 'callback_data' => "paygwopt-zarinPalMerchant"]],
        [['text' => $textbotlang['keyboard']['cashbackZarinPal'], 'callback_data' => "paygwopt-cashbackZarinPal"]],
        [['text' => $textbotlang['keyboard']['minAmountZarinPal'], 'callback_data' => "paygwopt-minAmountZarinPal"], ['text' => $textbotlang['keyboard']['maxAmountZarinPal'], 'callback_data' => "paygwopt-maxAmountZarinPal"]],
        [['text' => $textbotlang['keyboard']['setEducationZarinPal'], 'callback_data' => "paygwopt-setEducationZarinPal"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$keyboardvariza = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['varizaApiToken'], 'callback_data' => "paygwopt-varizaApiToken"], ['text' => $textbotlang['keyboard']['varizaWebhookSecret'], 'callback_data' => "paygwopt-varizaWebhookSecret"]],
        [['text' => $textbotlang['keyboard']['cashbackVariza'], 'callback_data' => "paygwopt-cashbackVariza"]],
        [['text' => $textbotlang['keyboard']['minAmountVariza'], 'callback_data' => "paygwopt-minAmountVariza"], ['text' => $textbotlang['keyboard']['maxAmountVariza'], 'callback_data' => "paygwopt-maxAmountVariza"]],
        [['text' => $textbotlang['keyboard']['setEducationVariza'], 'callback_data' => "paygwopt-setEducationVariza"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$aqayepardakht = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['setAqayePardakhtMerchant'], 'callback_data' => "paygwopt-setAqayePardakhtMerchant"], ['text' => $textbotlang['keyboard']['cashbackAqayePardakht'], 'callback_data' => "paygwopt-cashbackAqayePardakht"]],
        [['text' => $textbotlang['keyboard']['minAmountAqayePardakht'], 'callback_data' => "paygwopt-minAmountAqayePardakht"], ['text' => $textbotlang['keyboard']['maxAmountAqayePardakht'], 'callback_data' => "paygwopt-maxAmountAqayePardakht"]],
        [['text' => $textbotlang['keyboard']['setEducationAqayePardakht'], 'callback_data' => "paygwopt-setEducationAqayePardakht"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$NowPaymentsManage = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['apiPlisio'], 'callback_data' => "paygwopt-apiPlisio"], ['text' => $textbotlang['keyboard']['cashbackPlisio'], 'callback_data' => "paygwopt-cashbackPlisio"]],
        [['text' => $textbotlang['keyboard']['minAmountPlisio'], 'callback_data' => "paygwopt-minAmountPlisio"], ['text' => $textbotlang['keyboard']['maxAmountPlisio'], 'callback_data' => "paygwopt-maxAmountPlisio"]],
        [['text' => $textbotlang['keyboard']['setEducationPlisio'], 'callback_data' => "paygwopt-setEducationPlisio"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$setting_panel = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['featureStatus']], ['text' => $textbotlang['keyboard']['adminSection']]],
        [['text' => $textbotlang['keyboard']['channelSettings']], ['text' => $textbotlang['keyboard']['botReports']]],
        [['text' => $textbotlang['keyboard']['agentMembershipFee']], ['text' => $textbotlang['keyboard']['qrBackground']]],
        [['text' => $textbotlang['keyboard']['setTestAccountLimitAll']]],
        [['text' => $textbotlang['keyboard']['activateWebPanel']], ['text' => $textbotlang['keyboard']['optimizeBot']]],
        [['text' => $textbotlang['keyboard']['setBotCommands']], ['text' => $textbotlang['keyboard']['apiToken']]],
        [['text' => $textbotlang['keyboard']['reWebhookAgentBots']], ['text' => $textbotlang['keyboard']['sessionTimeoutBtn']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$PaySettingcard = getPaySettingValue("Cartstatus");
$PaySettingnow = getPaySettingValue("nowpaymentstatus");
$PaySettingaqayepardakht = getPaySettingValue("statusaqayepardakht");
$PaySettingpv = getPaySettingValue("Cartstatuspv");
$usernamecart = getPaySettingValue("CartDirect");
$Swapino = getPaySettingValue("statusSwapWallet");
$trnadoo = getPaySettingValue("statustarnado");
$paymentverify = getPaySettingValue("checkpaycartfirst");
$stmt = $pdo->prepare("SELECT COUNT(*) FROM payment_report WHERE id_user = :user_id AND payment_Status = 'paid'");
$stmt->bindValue(':user_id', $from_id);
$stmt->execute();
$paymentexits = (int) $stmt->fetchColumn();
$zarinpal = getPaySettingValue("zarinpalstatus");
$affilnecurrency = getPaySettingValue("digistatus");
$arzireyali3 = getPaySettingValue("statusiranpay3");
$abangateway4 = getPaySettingValue("statusiranpay4", "offiranpay4");
$paymentstatussnotverify = getPaySettingValue("paymentstatussnotverify");
$paymentsstartelegram = getPaySettingValue("statusstar");
$payment_status_nowpayment = getPaySettingValue("statusnowpayment");
$step_payment = [
    'inline_keyboard' => []
];
if ($PaySettingcard == "oncard" && intval($users['cardpayment']) == 1) {
    if ($PaySettingpv == "oncardpv") {
        $step_payment['inline_keyboard'][] = [
            ['text' => $textbotlang['textbot']['cartToCart'], 'url' => "https://t.me/$usernamecart"],
        ];
    } else {
        $step_payment['inline_keyboard'][] = [
            ['text' => $textbotlang['textbot']['cartToCart'], 'callback_data' => "cart_to_offline"],
        ];
    }
}
if (($paymentexits == 0 && $paymentverify == "onpayverify"))
    unset($step_payment['inline_keyboard']);
if ($PaySettingnow == "onnowpayment") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['nowPayment'], 'callback_data' => "plisio"]
    ];
}
if ($payment_status_nowpayment == "1") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['cryptoPayment'], 'callback_data' => "nowpayment"]
    ];
}
if ($affilnecurrency == "ondigi") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['nowPaymentTron'], 'callback_data' => "digitaltron"]
    ];
}
if ($Swapino == "onSwapinoBot") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['iranPay2'], 'callback_data' => "iranpay1"]
    ];
}
if ($trnadoo == "onternado") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['iranPay3'], 'callback_data' => "iranpay2"]
    ];
}
// Both halves matter: the admin has switched it on, *and* the key and endpoint
// exist. A gateway shown without them takes the buyer to a page that cannot be
// created — the button is the last place to find that out.
if (
    $abangateway4 == "oniranpay4"
    && trim((string) getPaySettingValue("apiiranpay4", "")) !== ""
    && trim((string) getPaySettingValue("apiiranpay4", "")) !== "0"
    && function_exists('abangatewayEndpoint') && abangatewayEndpoint() !== null
) {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['iranPay4'], 'callback_data' => "iranpay4"]
    ];
}
if ($arzireyali3 == "oniranpay3" && $paymentexits >= 2) {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['iranPay1'], 'callback_data' => "iranpay3"]
    ];
}
if ($PaySettingaqayepardakht == "onaqayepardakht") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['aqayePardakht'], 'callback_data' => "aqayepardakht"]
    ];
}
if ($zarinpal == "onzarinpal") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['zarinPal'], 'callback_data' => "zarinpal"]
    ];
}
$variza = getPaySettingValue("variza_status", "offvariza");
if (
    $variza == "onvariza"
    && trim((string) getPaySettingValue("variza_api_token", "")) !== ""
    && trim((string) getPaySettingValue("variza_api_token", "")) !== "0"
    && trim((string) getPaySettingValue("variza_webhook_secret", "")) !== ""
    && trim((string) getPaySettingValue("variza_webhook_secret", "")) !== "0"
) {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['variza'], 'callback_data' => "variza"]
    ];
}
if ($paymentstatussnotverify == "onverifypay") {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['paymentNotVerify'], 'callback_data' => "paymentnotverify"]
    ];
}
if (intval($paymentsstartelegram) == 1) {
    $step_payment['inline_keyboard'][] = [
        ['text' => $textbotlang['textbot']['starTelegram'], 'callback_data' => "startelegrams"]
    ];
}
$step_payment['inline_keyboard'][] = [
    ['text' => $textbotlang['keyboard']['closeList'], 'callback_data' => "colselist"]
];
$step_payment = json_encode($step_payment);
$keyboardhelpadmin = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['addEducation']], ['text' => $textbotlang['keyboard']['deleteEducation']]],
        [['text' => $textbotlang['keyboard']['editEducation']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$shopkeyboard = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['shopFeatureStatus']]],
        [['text' => $textbotlang['keyboard']['manageCategory']], ['text' => $textbotlang['keyboard']['manageProducts']]],
        [['text' => $textbotlang['keyboard']['manageGiftCode']], ['text' => $textbotlang['keyboard']['manageDiscountCode']]],
        [['text' => $textbotlang['keyboard']['minBulkBalance']], ['text' => $textbotlang['keyboard']['renewalCashback']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$wheelFeatures = [
    'wheelagentfirst' => ['label' => $textbotlang['keyboard']['firstPurchaseWheel'], 'setting' => 'statusfirstwheel', 'on' => '1', 'off' => '0'],
    'wheelagent' => ['label' => $textbotlang['keyboard']['agentWheelOfLuck'], 'setting' => 'wheelagent', 'on' => '1', 'off' => '0'],
    'Dice' => ['label' => $textbotlang['keyboard']['wheelGameType'], 'setting' => 'Dice', 'on' => '1', 'off' => '0', 'onText' => $textbotlang['keyboard']['wheelModeDice'], 'offText' => $textbotlang['keyboard']['wheelModeSlot']],
];
$lotteryFeatures = [
    'score' => ['label' => $textbotlang['keyboard']['nightLottery'], 'setting' => 'scorestatus', 'on' => '1', 'off' => '0'],
    'Lotteryagent' => ['label' => $textbotlang['keyboard']['agentLottery'], 'setting' => 'Lotteryagent', 'on' => '1', 'off' => '0'],
];
$featureCategories = [
    'general' => [
        'label' => $textbotlang['keyboard']['featureCategoryGeneral'],
        'features' => [
            'statusbot' => ['label' => $textbotlang['Admin']['Status']['statusBot'], 'setting' => 'Bot_Status', 'on' => 'botstatuson', 'off' => 'botstatusoff'],
            'role' => ['label' => $textbotlang['Admin']['Status']['statusRole'], 'setting' => 'roll_Status', 'on' => 'rolleon', 'off' => 'rolleoff'],
            'notifnew' => ['label' => $textbotlang['Admin']['Status']['statusNotifNewUser'], 'setting' => 'statusnewuser', 'on' => 'onnewuser', 'off' => 'offnewuser'],
            'usernamebtn' => ['label' => $textbotlang['Admin']['Status']['statusUsernameBtn'], 'setting' => 'NotUser', 'on' => 'onnotuser', 'off' => 'offnotuser'],
            'inlinebtnmain' => ['label' => $textbotlang['Admin']['Status']['inlinebtns'], 'setting' => 'inlinebtnmain', 'on' => 'oninline', 'off' => 'offinline'],
            'keyconfig' => ['label' => $textbotlang['keyboard']['configKeyboard'], 'setting' => 'status_keyboard_config', 'on' => '1', 'off' => '0'],
            'statussupportpv' => ['label' => $textbotlang['keyboard']['supportInPv'], 'setting' => 'statussupportpv', 'on' => 'onpvsupport', 'off' => 'offpvsupport'],
            'btn_status_category' => ['label' => $textbotlang['keyboard']['educationCategory'], 'setting' => 'categoryhelp', 'on' => '1', 'off' => '0'],
            'linkappstatus' => ['label' => $textbotlang['keyboard']['appDownloadLinkAlt'], 'setting' => 'linkappstatus', 'on' => '1', 'off' => '0', 'config' => 'linkappsetting'],
            'Authenticationphone' => ['label' => $textbotlang['Admin']['Status']['Authenticationphone'], 'setting' => 'get_number', 'on' => 'onAuthenticationphone', 'off' => 'offAuthenticationphone'],
            'Authenticationiran' => ['label' => $textbotlang['Admin']['Status']['Authenticationiran'], 'setting' => 'iran_number', 'on' => 'onAuthenticationiran', 'off' => 'offAuthenticationiran'],
            'verifystart' => ['label' => $textbotlang['keyboard']['authenticate'], 'setting' => 'verifystart', 'on' => 'onverify', 'off' => 'offverify'],
            'verifybyuser' => ['label' => $textbotlang['keyboard']['authWithLink'], 'setting' => 'verifybucodeuser', 'on' => 'onverify', 'off' => 'offverify'],
        ],
    ],
    'sales' => [
        'label' => $textbotlang['keyboard']['featureCategorySales'],
        'features' => [
            'bulkbuy' => ['label' => $textbotlang['keyboard']['bulkPurchaseStatus'], 'setting' => 'bulkbuy', 'on' => 'onbulk', 'off' => 'offbulk'],
            'compycart' => ['label' => $textbotlang['keyboard']['copyCard'], 'setting' => 'statuscopycart', 'on' => '1', 'off' => '0'],
            'Debtsettlement' => ['label' => $textbotlang['keyboard']['settleDebt'], 'setting' => 'Debtsettlement', 'on' => '1', 'off' => '0'],
            'alert_balance' => ['label' => $textbotlang['keyboard']['lowBalanceAlert'], 'setting' => 'alert_balance', 'on' => '1', 'off' => '0', 'config' => 'setlowbalancealert'],
            'changeloc' => ['label' => $textbotlang['keyboard']['locationChangeLimit'], 'setting' => 'statuslimitchangeloc', 'on' => '1', 'off' => '0', 'config' => 'changeloclimit'],
            'statusnamecustom' => ['label' => $textbotlang['keyboard']['configNote'], 'setting' => 'statusnamecustom', 'on' => 'onnamecustom', 'off' => 'offnamecustom'],
            'statusnamecustomf' => ['label' => $textbotlang['keyboard']['userNote'], 'setting' => 'statusnoteforf', 'on' => '1', 'off' => '0'],
            'affiliates' => ['label' => $textbotlang['keyboard']['affiliateGift'], 'config' => 'affiliatesettings'],
            'score' => $lotteryFeatures['score'] + ['config' => 'lotterysettings'],
        ],
    ],
    'cron' => [
        'label' => $textbotlang['keyboard']['featureCategoryCron'],
        'features' => [
            'crontest' => ['label' => $textbotlang['keyboard']['cronTest'], 'cron' => 'test'],
            'cronday' => ['label' => $textbotlang['keyboard']['cronTime'], 'cron' => 'day', 'config' => 'settimecornday'],
            'cronvolume' => ['label' => $textbotlang['keyboard']['cronVolume'], 'cron' => 'volume', 'config' => 'settimecornvolume'],
            'on_hold' => ['label' => $textbotlang['keyboard']['cronFirstConnection'], 'cron' => 'on_hold', 'config' => 'setting_on_holdcron'],
            'notifremove' => ['label' => $textbotlang['keyboard']['cronDelete'], 'cron' => 'remove', 'config' => 'settimecornremove'],
            'notifremove_volume' => ['label' => $textbotlang['keyboard']['cronDeleteVolume'], 'cron' => 'remove_volume', 'config' => 'settimecornremovevolume'],
            'uptime_node' => ['label' => $textbotlang['keyboard']['nodeUptime'], 'cron' => 'uptime_node'],
            'uptime_panel' => ['label' => $textbotlang['keyboard']['panelUptime'], 'cron' => 'uptime_panel'],
        ],
    ],
];
function featureIsOn($feature, $setting)
{
    if (isset($feature['cron'])) {
        return !empty(json_decode($setting['cron_status'], true)[$feature['cron']]);
    }
    return $setting[$feature['setting']] == $feature['on'];
}
function featureCategoryKeyboard($categoryKey)
{
    global $featureCategories, $textbotlang;
    $setting = config_all('setting');
    $rows = [];
    $settingsButtons = [];
    foreach ($featureCategories[$categoryKey]['features'] as $featureKey => $feature) {
        if (!isset($feature['setting']) && !isset($feature['cron'])) {
            $settingsButtons[] = ['text' => $feature['label'], 'callback_data' => $feature['config']];
            continue;
        }
        $row = [
            ['text' => $textbotlang['Admin']['Status'][featureIsOn($feature, $setting) ? 'statuson' : 'statusoff'], 'callback_data' => "feature-$categoryKey-$featureKey"],
            ['text' => $feature['label'], 'callback_data' => "feature-$categoryKey-$featureKey"],
        ];
        if (isset($feature['config'])) {
            array_unshift($row, ['text' => "⚙️", 'callback_data' => $feature['config']]);
        }
        $rows[] = $row;
    }
    array_push($rows, ...array_chunk($settingsButtons, 2));
    $categoryKeys = array_keys($featureCategories);
    $page = array_search($categoryKey, $categoryKeys);
    $pageCount = count($categoryKeys);
    $rows[] = [
        ['text' => "◀️", 'callback_data' => "featurecat-" . $categoryKeys[($page + $pageCount - 1) % $pageCount]],
        ['text' => ($page + 1) . " / $pageCount", 'callback_data' => "none"],
        ['text' => "▶️", 'callback_data' => "featurecat-" . $categoryKeys[($page + 1) % $pageCount]],
    ];
    return json_encode(['inline_keyboard' => $rows]);
}
function wheelAdminNavigation(?string $parent = null): array
{
    $main = ['text' => '🏠 منوی اصلی', 'callback_data' => 'nw7_admin_back'];
    return $parent === null ? [$main] : [
        ['text' => '↩️ صفحه قبل', 'callback_data' => $parent], $main,
    ];
}

function wheelSettingsMenu()
{
    global $wheelFeatures;
    $setting = config_all('setting');
    $first = featureIsOn($wheelFeatures['wheelagentfirst'], $setting);
    $agents = featureIsOn($wheelFeatures['wheelagent'], $setting);
    $dice = featureIsOn($wheelFeatures['Dice'], $setting);
    $amount = number_format((int) ($setting['wheelـluck_price'] ?? 0));

    $rows = [
        [
            ['text' => '🛒 خرید اول · '.($first ? 'فعال' : 'خاموش'), 'callback_data' => 'wheel-wheelagentfirst'],
            ['text' => '👥 نمایندگان · '.($agents ? 'فعال' : 'خاموش'), 'callback_data' => 'wheel-wheelagent'],
        ],
        [
            ['text' => $dice ? '🎲 حالت تاس' : '🎰 حالت اسلات', 'callback_data' => 'wheel-Dice'],
            ['text' => '🎯 احتمال برد', 'callback_data' => 'nw7b_odds'],
        ],
        [
            ['text' => '💰 مبلغ جایزه', 'callback_data' => 'wheelprize'],
            ['text' => '⏱ فاصله بازی', 'callback_data' => 'nw7c_limits'],
        ],
        [
            ['text' => '⚡ شانس تشویقی', 'callback_data' => 'nw72_menu'],
            ['text' => '🎁 شانس هدیه', 'callback_data' => 'nw7d_grant'],
        ],
        [
            ['text' => '📊 گزارش مالی', 'callback_data' => 'nw7e_report'],
            ['text' => '🛠 سلامت و صف', 'callback_data' => 'nw7f2_home'],
        ],
        wheelAdminNavigation(),
    ];
    $body = "🎡 <b>مدیریت گردونه شانس</b>\n\nجایزهٔ هر برد: <b>$amount تومان</b>\nفاصلهٔ شانس رایگان: <b>".nw7cHours($setting)." ساعت</b>";
    return [$body, json_encode(['inline_keyboard' => $rows], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)];
}
function nw72Bonus(array $settings, string $kind): int {
    if (!in_array($kind,['buy','renew','referral'],true)) return 0;
    $v=(string)($settings['nuro_wheel_bonus_'.$kind] ?? '0');
    return in_array($v,['0','1','2','3','4','5'],true)?(int)$v:0;
}
require_once __DIR__.'/nuro_wheel_retry.php';
function nw72RenewBonus(PDO $pdo, string $id, string $order): void {
    try {
        $qty=nw72Bonus(config_all('setting',true),'renew');
        if (!$qty || !ctype_digit($id) || !ctype_digit($order) || $order==='0') return;
        $q=nw7fQuery($pdo,"SELECT id FROM service_other WHERE id=? AND id_user=? AND type IN ('extend_user','extends_not_user') AND status='paid' AND CAST(price AS DECIMAL(20,2))>0",[$order,$id]);
        if (!$q->fetchColumn()) return;
        nw7fEnqueue($pdo,'renew:'.$order,$id,$qty);
    } catch (Throwable $e) { error_log('NURO renewal bonus enqueue failed: '.get_class($e)); }
}
function nw72ReferralBonus(PDO $pdo, string $id, string $invoice, string $username): void {
    try {
        $qty=nw72Bonus(config_all('setting',true),'referral');
        if (!$qty || !ctype_digit($id) || !preg_match('/^[a-f0-9]{8,15}$/D',$invoice)) return;
        $q=nw7fQuery($pdo,"SELECT i.refral FROM invoice i JOIN user u ON u.id=i.refral WHERE i.id_invoice=? AND i.id_user=? AND i.username=? AND i.Status='active' AND CAST(i.price_product AS DECIMAL(20,2))>0 AND u.User_Status='Active'",[$invoice,$id,$username]);
        $ref=(string)$q->fetchColumn();
        if (!ctype_digit($ref) || $ref==='0' || $ref===$id) return;
        nw7fEnqueue($pdo,'referral:'.$id,$ref,$qty);
    } catch (Throwable $e) { error_log('NURO referral bonus enqueue failed: '.get_class($e)); }
}
function nw72WalletBuy(PDO $pdo, string $id, string $invoice, string $username): void {
    nw72ReferralBonus($pdo,$id,$invoice,$username);
    try {
        $qty=nw72Bonus(config_all('setting',true),'buy');
        if (!$qty || !preg_match('/^[0-9]+$/D',$id) || !preg_match('/^[a-f0-9]{8,15}$/D',$invoice)) return;
        $q=nw7fQuery($pdo,"SELECT id_invoice FROM invoice WHERE id_invoice=? AND id_user=? AND username=? AND Status='active' AND price_product>0",[$invoice,$id,$username]);
        if (!$q->fetchColumn()) return;
        nw7fEnqueue($pdo,'buy:'.$invoice,$id,$qty);
    } catch (Throwable $e) { error_log('NURO wheel buy bonus enqueue failed: '.get_class($e)); }
}

function nw72Menu(): array {
    $s=config_all('setting'); $rows=[];
    $body="<b>تنظیم شانس تشویقی</b>\n\nشانس معرفی برای نخستین خرید واجد شرایط هر زیرمجموعه پس از فعال‌سازی تنظیمات ثبت می‌شود. خرید و تمدید در مسیرهای پشتیبانی‌شده فعال هستند.\n";
    foreach(['buy'=>'خرید موفق','renew'=>'تمدید موفق','referral'=>'معرفی دوستان'] as $kind=>$label) {
        $v=nw72Bonus($s,$kind);
        $body.="\n$label: ".($v===0?'غیرفعال':$v.' شانس');
        $rows[]=[['text'=>$label,'callback_data'=>'nw72_menu','icon_custom_emoji_id'=>($kind==='buy'?'5431615341321012110':($kind==='renew'?'5429363197909942892':'6034969813032374911'))]];
        foreach(array_chunk(range(0,5),2) as $pair) {
            $row=[]; foreach($pair as $n) $row[]=['text'=>$n===0?'خاموش':(string)$n,'callback_data'=>'nw72_set_'.$kind.'_'.$n,'style'=>$v===$n?'success':'primary','icon_custom_emoji_id'=>'5431615341321012110']; $rows[]=$row;
        }
    }
    $rows[]=wheelAdminNavigation('wheelsettings');
    return [$body,json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE)];
}

function nw7eHistory(PDO $pdo, int $page, string $uid = ''): array {
    if ($uid !== '' && !preg_match('/^[1-9][0-9]{0,19}$/D', $uid)) throw new InvalidArgumentException('Invalid user');
    $where = "price REGEXP '^[0-9]+$' AND CAST(price AS DECIMAL(30,0)) > 0";
    $args = [];
    if ($uid !== '') { $where .= ' AND id_user = ?'; $args[] = $uid; }
    $q = $pdo->prepare("SELECT COUNT(*) FROM wheel_list WHERE $where"); $q->execute($args);
    $count = (int)$q->fetchColumn(); $pages = max(1,(int)ceil($count/5)); $page = max(1,min($page,$pages)); $offset = ($page-1)*5;
    $q = $pdo->prepare("SELECT id,id_user,first_name,time,wheel_code,price FROM wheel_list WHERE $where ORDER BY id DESC LIMIT 5 OFFSET $offset"); $q->execute($args);
    $esc = static fn($s)=>htmlspecialchars(mb_substr((string)$s,0,80),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    $body = "<b>تاریخچه برندگان گردونه</b>\n\n".($uid !== '' ? 'کاربر: '.$esc($uid)."\n" : '')."تعداد برد: $count | صفحه $page از $pages\n\n";
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $body .= '<b>جایزه #'.$esc($r['id']).'</b> — '.$esc($r['first_name'])."\nشناسه: ".$esc($r['id_user'])."\nمبلغ ثبت‌شده: ".$esc($r['price'])." تومان\nزمان: ".$esc($r['time'])." | نتیجه: ".$esc($r['wheel_code'])."\n\n";
    }
    if (!$count) $body .= 'هیچ بردی ثبت نشده است.';
    $suffix = $uid === '' ? '' : ':'.$uid;
    $nav=[]; if ($page>1) $nav[]=['text'=>'قبلی','callback_data'=>'nw7e_hist:'.($page-1).$suffix,'icon_custom_emoji_id'=>'5429363197909942892'];
    if ($page<$pages) $nav[]=['text'=>'بعدی','callback_data'=>'nw7e_hist:'.($page+1).$suffix,'icon_custom_emoji_id'=>'5429363197909942892'];
    $rows=[]; if ($nav) $rows[]=$nav;
    $rows[]=[['text'=>'همه برندگان','callback_data'=>'nw7e_hist:1','icon_custom_emoji_id'=>'6034969813032374911'],['text'=>'جستجوی کاربر','callback_data'=>'nw7e_find','style'=>'primary','icon_custom_emoji_id'=>'5936143551854285132']];
    $rows[]=wheelAdminNavigation('nw7e_report');
    return [$body,json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)];
}

function nw7ePeriod(PDO $pdo, int $days): array {
    if (!in_array($days,[1,7,30],true)) throw new InvalidArgumentException('Invalid period');
    $end=new DateTimeImmutable(); $start=$end->sub(new DateInterval('P'.$days.'D'));
    $q=$pdo->prepare("SELECT COUNT(*) spins, COUNT(DISTINCT id_user) users, COALESCE(SUM(CASE WHEN price REGEXP '^[0-9]+$' AND CAST(price AS DECIMAL(30,0))>0 THEN 1 ELSE 0 END),0) wins, COALESCE(SUM(CASE WHEN price REGEXP '^[0-9]+$' THEN CAST(price AS DECIMAL(30,0)) ELSE 0 END),0) total FROM wheel_list WHERE time >= ? AND time <= ?");
    $q->execute([$start->format('Y/m/d H:i:s'),$end->format('Y/m/d H:i:s')]); $w=$q->fetch(PDO::FETCH_ASSOC);
    $q=$pdo->prepare("SELECT COALESCE(SUM(CASE WHEN delta>0 THEN delta ELSE 0 END),0) granted, COALESCE(SUM(CASE WHEN delta<0 THEN -delta ELSE 0 END),0) used FROM nuro_wheel_chance WHERE created_at >= TIMESTAMPADD(DAY, -?, CURRENT_TIMESTAMP) AND created_at <= CURRENT_TIMESTAMP");
    $q->execute([$days]); $c=$q->fetch(PDO::FETCH_ASSOC);
    $body="<b>گزارش $days روز اخیر گردونه</b>\n\n".'شرکت‌کنندگان یکتا: '.$w['users']."\n".'دفعات شرکت: '.$w['spins']."\n".'برد نقدی: '.$w['wins']."\n".'مجموع جوایز ثبت‌شده: '.$w['total']." تومان\n\n".'شانس اعطاشده: '.$c['granted']."\n".'شانس مصرف‌شده: '.$c['used']."\n\nبازه شناور است؛ مبالغ ثبت‌شده معادل تطبیق مالی مستقل نیستند.";
    $row=[]; foreach ([1,7,30] as $n) $row[]=['text'=>$n.' روز','callback_data'=>'nw7e_period:'.$n,'style'=>$n===$days?'success':'primary','icon_custom_emoji_id'=>'5429363197909942892'];
    return [$body,json_encode(['inline_keyboard'=>[$row,[['text'=>'به‌روزرسانی','callback_data'=>'nw7e_period:'.$days,'icon_custom_emoji_id'=>'5429363197909942892']],wheelAdminNavigation('nw7e_report')]],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)];
}

function nw7eReport(PDO $pdo): array {
    $w=$pdo->query("SELECT COUNT(*) AS spins, COUNT(DISTINCT id_user) AS users, COALESCE(SUM(CASE WHEN price REGEXP '^[0-9]+$' AND CAST(price AS DECIMAL(30,0))>0 THEN 1 ELSE 0 END),0) AS wins, COALESCE(SUM(CASE WHEN price REGEXP '^[0-9]+$' THEN CAST(price AS DECIMAL(30,0)) ELSE 0 END),0) AS total FROM wheel_list")->fetch(PDO::FETCH_ASSOC);
    $c=$pdo->query("SELECT COALESCE(SUM(CASE WHEN delta>0 THEN delta ELSE 0 END),0) AS granted, COALESCE(SUM(CASE WHEN delta<0 THEN -delta ELSE 0 END),0) AS used, COALESCE(SUM(CASE WHEN delta>0 AND event_key LIKE 'grant:%' THEN delta ELSE 0 END),0) AS manual, COALESCE(SUM(CASE WHEN delta>0 AND event_key LIKE 'buy:%' THEN delta ELSE 0 END),0) AS buy, COALESCE(SUM(CASE WHEN delta>0 AND event_key LIKE 'renew:%' THEN delta ELSE 0 END),0) AS renew, COALESCE(SUM(CASE WHEN delta>0 AND event_key LIKE 'referral:%' THEN delta ELSE 0 END),0) AS referral FROM nuro_wheel_chance")->fetch(PDO::FETCH_ASSOC);
    $fmt=static fn($n)=>preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', (string)$n);
    $body="<b>آمار و گزارش مالی گردونه</b>\n\n".'شرکت‌کنندگان یکتا: '.$fmt($w['users'])."\n".'دفعات شرکت: '.$fmt($w['spins'])."\n".'دفعات برد نقدی: '.$fmt($w['wins'])."\n".'مجموع جوایز ثبت‌شده: '.$fmt($w['total'])." تومان\n\n".'شانس هدیه اعطاشده: '.$fmt($c['granted'])."\n".'شانس هدیه مصرف‌شده: '.$fmt($c['used'])."\n".'اعطای دستی: '.$fmt($c['manual'])."\n".'خرید: '.$fmt($c['buy'])."\n".'تمدید: '.$fmt($c['renew'])."\n".'معرفی: '.$fmt($c['referral'])."\n\nآمار از کل سوابق موجود محاسبه می‌شود؛ مبلغ ثبت‌شده لزوماً معادل تطبیق مالی مستقل نیست.";
    try {
        $retry=nw7fStatus($pdo);
        $body.="\n\n<b>بازیابی شانس تشویقی</b>\nدر صف: ".$retry['pending']." | پردازش‌شده: ".$retry['done']."\nبیش از ۱۰ دقیقه در صف: ".$retry['delayed'];
    } catch (Throwable $e) { $body.="\nوضعیت صف بازیابی در دسترس نیست."; }
    return [$body,json_encode(['inline_keyboard'=>[[['text'=>'به‌روزرسانی','callback_data'=>'nw7e_report','icon_custom_emoji_id'=>'5429363197909942892','style'=>'primary']],[['text'=>'تاریخچه برندگان','callback_data'=>'nw7e_hist:1','style'=>'primary','icon_custom_emoji_id'=>'5431638229201731931']],[['text'=>'گزارش بازه زمانی','callback_data'=>'nw7e_period:7','style'=>'primary','icon_custom_emoji_id'=>'5778560317000782862']],wheelAdminNavigation('wheelsettings')]],JSON_UNESCAPED_UNICODE)];
}

function nw7FinalTime(int $seconds): string {
    if ($seconds<=0) return 'آماده شرکت';
    $minutes=(int)ceil($seconds/60);
    $days=intdiv($minutes,1440); $minutes%=1440;
    $hours=intdiv($minutes,60); $minutes%=60;
    $parts=[];
    if ($days) $parts[]=$days.' روز';
    if ($hours) $parts[]=$hours.' ساعت';
    if ($minutes) $parts[]=$minutes.' دقیقه';
    return implode(' و ',$parts);
}
function nw7FinalBtn(string $label,string $cb,string $icon): array {
    return ['text'=>$label,'callback_data'=>$cb,'icon_custom_emoji_id'=>$icon];
}
function nw7FinalResultMarkup(): string {
    return json_encode(['inline_keyboard'=>[
        [['text' => '📜 تاریخچه من', 'callback_data' => 'nw6_history']],
        [
            ['text' => '↩️ صفحه قبل', 'callback_data' => 'nw6_home'],
            ['text' => '🏠 منوی اصلی', 'callback_data' => 'nw6_close'],
        ]
    ]],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
}
function nw7dBalance(PDO $pdo, $id): int {
    $q=$pdo->prepare('SELECT COALESCE(SUM(delta),0) FROM nuro_wheel_chance WHERE user_id=?');
    $q->execute([(string)$id]); return max(0,(int)$q->fetchColumn());
}
function nw7dMenu(): array {
    return ["<b>مدیریت شانس هدیه</b>\n\nبرای اعطای شانس، دستور زیر را با شناسه عددی کاربر و تعداد ۱ تا ۲۰ ارسال کنید:\n<code>/nwgrant 123456789 2</code>\nشانس هدیه پس از مصرف شانس رایگان قابل استفاده است.",json_encode(['inline_keyboard'=>[wheelAdminNavigation('wheelsettings')]],JSON_UNESCAPED_UNICODE)];
}
function nw7cHours(array $s): int {
    $v=(string)($s['nuro_wheel_hours'] ?? '24');
    return in_array($v,['1','6','12','24','48','72'],true)?(int)$v:24;
}
function nw7cLimitsMenu(): array {
    $h=nw7cHours(config_all('setting')); $rows=[];
    foreach(array_chunk([1,6,12,24,48,72],2) as $pair) {
        $row=[]; foreach($pair as $n) $row[]=['text'=>$n.' ساعت','callback_data'=>'nw7c_hours_'.$n,'style'=>$n===$h?'success':'primary','icon_custom_emoji_id'=>'5429363197909942892']; $rows[]=$row;
    }
    $rows[]=wheelAdminNavigation('wheelsettings');
    return ["<b>محدودیت شرکت در گردونه</b>\n\nفاصله فعلی: $h ساعت\nهر کاربر پس از پایان این فاصله یک شانس رایگان دارد.",json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE)];
}
function nw7bWinningValues(array $setting): array {
    $dice = (int)($setting['Dice'] ?? 0) === 1;
    $max = $dice ? 6 : 64;
    $base = $dice ? [6] : [1,43,64,22];
    $raw = $setting['nuro_wheel_odds_'.($dice?'d':'s')] ?? '';
    if (!ctype_digit((string)$raw) || (int)$raw < 1 || (int)$raw > $max) return $base;
    $order = array_values(array_unique(array_merge($base,range(1,$max))));
    return array_slice($order,0,(int)$raw);
}
function nw7bOddsMenu(): array {
    $setting = config_all('setting');
    $dice = (int)($setting['Dice'] ?? 0) === 1;
    $mode = $dice ? 'd' : 's';
    $max = $dice ? 6 : 64;
    $wins = nw7bWinningValues($setting);
    $pct = static fn($n) => number_format(100*$n/$max,2).'%';
    $rows = [];
    foreach(array_chunk($dice?[1,2,3,4,5,6]:[1,2,4,8,16,32,48,64],2) as $pair) {
        $row=[];
        foreach($pair as $n) $row[]=['text'=>$pct($n).' | '.$n.'/'.$max,'callback_data'=>'nw7b_set_'.$mode.'_'.$n,'style'=>count($wins)===$n?'success':'primary','icon_custom_emoji_id'=>'5942783678668085067'];
        $rows[]=$row;
    }
    $rows[]=wheelAdminNavigation('wheelsettings');
    $body='<b>تنظیم احتمال برد</b>'."\n\n".'حالت: '.($dice?'تاس':'اسلات')."\n".'نسبت نتایج برنده: '.$pct(count($wins))."\n".'نتایج برنده: '.implode('، ',$wins)."\n\n".'درصدها با فرض توزیع یکنواخت نتایج تلگرام محاسبه شده‌اند. تغییر تنظیم برای بازی‌های بعدی است.';
    return [$body,json_encode(['inline_keyboard'=>$rows],JSON_UNESCAPED_UNICODE)];
}

function lotterySettingsMenu()
{
    global $lotteryFeatures, $textbotlang;
    $setting = config_all('setting');
    $rows = [];
    foreach ($lotteryFeatures as $featureKey => $feature) {
        $rows[] = [
            ['text' => $textbotlang['Admin']['Status'][featureIsOn($feature, $setting) ? 'statuson' : 'statusoff'], 'callback_data' => "lottery-$featureKey"],
            ['text' => $feature['label'], 'callback_data' => "lottery-$featureKey"],
        ];
    }
    $prizes = json_decode($setting['Lottery_prize'], true);
    foreach (['one' => 'setFirstPrize', 'tow' => 'setSecondPrize', 'theree' => 'setThirdPrize'] as $prizeKey => $labelKey) {
        $rows[] = [
            ['text' => number_format((int) ($prizes[$prizeKey] ?? 0)), 'callback_data' => "lotteryprize-$prizeKey"],
            ['text' => $textbotlang['keyboard'][$labelKey], 'callback_data' => "lotteryprize-$prizeKey"],
        ];
    }
    $rows[] = [['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "featurecat-sales"]];
    $text = sprintf($textbotlang['Admin']['Status']['lotterySettings'], number_format((int) ($prizes['one'] ?? 0)), number_format((int) ($prizes['tow'] ?? 0)), number_format((int) ($prizes['theree'] ?? 0)));
    return [$text, json_encode(['inline_keyboard' => $rows])];
}
function affiliateSettingsMenu()
{
    global $textbotlang;
    $setting = config_all('setting');
    $affiliateSetting = select("affiliates", "*", null, null, "select");
    $commissionText = $textbotlang['Admin']['Status'][$affiliateSetting['status_commission'] == "oncommission" ? 'statuson' : 'statusoff'];
    $firstBuyText = $affiliateSetting['porsant_one_buy'] == "on_buy_porsant" ? $textbotlang['keyboard']['firstPurchaseBtn'] : $textbotlang['keyboard']['allPurchases'];
    $startGiftText = $textbotlang['Admin']['Status'][$affiliateSetting['Discount'] == "onDiscountaffiliates" ? 'statuson' : 'statusoff'];
    $percentText = ($setting['affiliatespercentage'] ?? 0) . "%";
    $giftAmountText = number_format((int) $affiliateSetting['price_Discount']);
    $rows = [
        [['text' => $commissionText, 'callback_data' => "affiliate-commission"], ['text' => $textbotlang['keyboard']['purchaseCommission'], 'callback_data' => "affiliate-commission"]],
        [['text' => $firstBuyText, 'callback_data' => "affiliate-firstbuy"], ['text' => $textbotlang['keyboard']['firstPurchaseCommission'], 'callback_data' => "affiliate-firstbuy"]],
        [['text' => $percentText, 'callback_data' => "affiliate-percent"], ['text' => $textbotlang['keyboard']['setAffiliatePercent'], 'callback_data' => "affiliate-percent"]],
        [['text' => $startGiftText, 'callback_data' => "affiliate-startgift"], ['text' => $textbotlang['keyboard']['startGift'], 'callback_data' => "affiliate-startgift"]],
        [['text' => $giftAmountText, 'callback_data' => "affiliate-giftamount"], ['text' => $textbotlang['keyboard']['startGiftAmount'], 'callback_data' => "affiliate-giftamount"]],
        [['text' => $textbotlang['keyboard']['setAffiliateBanner'], 'callback_data' => "affiliate-banner"]],
        [['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "featurecat-sales"]],
    ];
    $text = sprintf($textbotlang['Admin']['affiliates']['settingsTitle'], $commissionText, $firstBuyText, $percentText, $startGiftText, $giftAmountText);
    return [$text, json_encode(['inline_keyboard' => $rows])];
}
function cronStatusMenu()
{
    global $textbotlang, $domainhosts;
    require_once __DIR__ . '/cronbot/jobs.php';
    $labels = $textbotlang['Admin']['cronHealth'];
    $cronStatus = json_decode((string) @file_get_contents(__DIR__ . '/storage/cron_status.json'), true) ?: [];
    if (!is_array($cronStatus)) $cronStatus = [];
    $setting = config_all('setting');
    $timeAgo = fn($time) => time() - $time < 60 ? $labels['justNow'] : sprintf($labels['minutesAgo'], intdiv(time() - $time, 60));
    $dispatcherRunning = isset($cronStatus['dispatcher']) && time() - $cronStatus['dispatcher'] <= 180
        && ($cronStatus['pdo_mysql'] ?? true) && ($cronStatus['can_start_jobs'] ?? true);
    $cronFlags = json_decode((string)($setting['cron_status'] ?? ''), true);
    $disabled = [
        'lottery' => (int)($setting['scorestatus'] ?? 0) !== 1,
        'uptime_node' => empty($cronFlags['uptime_node']),
        'uptime_panel' => empty($cronFlags['uptime_panel']),
        'alert_balance' => (string)($setting['alert_balance'] ?? '0') !== '1',
        'croncard' => config_get('pay', 'autoconfirmcart') !== 'onauto',
    ];
    $lines = [];
    foreach (mirza_cron_jobs() as $job) {
        [$minute, $hour] = explode(' ', $job['schedule']);
        $intervalMinutes = str_starts_with($hour, '*/') ? (int) substr($hour, 2) * 60
            : ($hour !== '*' ? 1440 : (str_starts_with($minute, '*/') ? (int) substr($minute, 2) : ($minute === '*' ? 1 : 60)));
        $lastRun = $cronStatus['jobs'][$job['job']] ?? null;
        if (!empty($disabled[$job['job']])) {
            $icon = "⏸";
            $when = $labels['disabled'];
        } elseif (!$lastRun) {
            $icon = "❌";
            $when = $labels['never'];
        } else {
            $icon = !empty($lastRun['error']) ? "⚠️" : (time() - $lastRun['time'] <= $intervalMinutes * 120 + 120 ? "✅" : "❌");
            $when = $timeAgo($lastRun['time']);
        }
        $lines[] = "$icon {$job['title']} — $when";
    }
    $text = $labels['title'] . "\n\n" . ($dispatcherRunning ? $labels['running'] : $labels['stopped']) . "\n";
    $text .= sprintf($labels['lastRun'], isset($cronStatus['dispatcher']) ? $timeAgo($cronStatus['dispatcher']) : $labels['never']) . "\n\n";
    if (isset($cronStatus['pdo_mysql']) && !$cronStatus['pdo_mysql']) {
        $text .= sprintf($labels['missingMysql'], htmlspecialchars((string) $cronStatus['php_cli'])) . "\n\n";
    }
    if (isset($cronStatus['can_start_jobs']) && !$cronStatus['can_start_jobs']) {
        $text .= n5('❌ اجرای فرایندهای کرون در PHP غیرفعال است.', '❌ PHP cannot start cron processes.',
            '❌ PHP не может запускать процессы cron.', '❌ PHP 无法启动定时任务进程。') . "\n\n";
    }
    $text .= implode("\n", $lines);
    if (!$dispatcherRunning) {
        $text .= "\n\n" . sprintf($labels['command'], htmlspecialchars(mirza_cron_dispatcher_command((string) $domainhosts)));
    }
    $keyboard = json_encode([
        'inline_keyboard' => [
            [['text' => $labels['refresh'], 'callback_data' => "cronstatus_refresh"], ['text' => $labels['fix'], 'callback_data' => "cronstatus_fix"]],
            nuroAdminNavigation(),
        ]
    ]);
    return [$text, $keyboard];
}
function giftCodesMenu()
{
    global $pdo, $textbotlang;
    $giftCodes = $pdo->query("SELECT code, price FROM discount")->fetchAll(PDO::FETCH_ASSOC);
    $rows = [[['text' => $textbotlang['keyboard']['createGiftCode'], 'callback_data' => "giftcode_create"]]];
    foreach ($giftCodes as $giftCode) {
        $rows[] = [
            ['text' => "❌", 'callback_data' => "giftcode_delete_{$giftCode['code']}"],
            ['text' => "{$giftCode['code']} (" . number_format((int) $giftCode['price']) . ")", 'callback_data' => "giftcode_show_{$giftCode['code']}"],
        ];
    }
    $rows[] = [['text' => $textbotlang['keyboard']['backToShopMenu'], 'callback_data' => "shopmenu_open"]];
    $text = sprintf($textbotlang['Admin']['Discount']['giftManage'], count($giftCodes));
    return [$text, json_encode(['inline_keyboard' => $rows])];
}
$wheelFlowKeyboard = json_encode(['inline_keyboard' => [wheelAdminNavigation('wheelsettings')]], JSON_UNESCAPED_UNICODE);
$lotteryFlowKeyboard = json_encode(['inline_keyboard' => [[['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "lotterysettings"]]]]);
$affiliateFlowKeyboard = json_encode(['inline_keyboard' => [[['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "affiliatesettings"]]]]);
$giftCodeFlowKeyboard = json_encode(['inline_keyboard' => [[['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "giftcode_list"]]]]);
$discountCodeFlowKeyboard = json_encode(['inline_keyboard' => [[['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "discountcode_list"]]]]);
function editFlowMessage($text, $keyboard)
{
    global $from_id, $message_id, $datain, $user;
    $flowMessageId = json_decode($user['Processing_value'], true)['message_id'] ?? $message_id;
    if ($datain == "") {
        deletemessage($from_id, $message_id);
    }
    Editmessagetext($from_id, $flowMessageId, $text, $keyboard);
}
function discountPanelsKeyboard()
{
    global $pdo, $textbotlang;
    $rows = [[['text' => $textbotlang['keyboard']['allPanels'], 'callback_data' => "discountpanel_all"]]];
    foreach ($pdo->query("SELECT name_panel, code_panel FROM marzban_panel ORDER BY display_order, id")->fetchAll(PDO::FETCH_ASSOC) as $panel) {
        $rows[] = [['text' => $panel['name_panel'], 'callback_data' => "discountpanel_{$panel['code_panel']}"]];
    }
    $rows[] = [['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "discountcode_list"]];
    return json_encode(['inline_keyboard' => $rows]);
}
function discountProductsKeyboard($location)
{
    global $pdo, $textbotlang;
    $stmt = $pdo->prepare("SELECT name_product, code_product FROM product WHERE Location = :location OR Location = '/all' ORDER BY display_order, id");
    $stmt->execute([':location' => $location]);
    $rows = [[['text' => $textbotlang['keyboard']['allProducts'], 'callback_data' => "discountproduct_all"]]];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $product) {
        $rows[] = [['text' => $product['name_product'], 'callback_data' => "discountproduct_{$product['code_product']}"]];
    }
    $rows[] = [['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => "discountcode_list"]];
    return json_encode(['inline_keyboard' => $rows]);
}
function discountCodesMenu()
{
    global $pdo, $textbotlang;
    $discountCodes = $pdo->query("SELECT codeDiscount, price FROM discountsell")->fetchAll(PDO::FETCH_ASSOC);
    $rows = [[['text' => $textbotlang['keyboard']['createDiscountCode'], 'callback_data' => "discountcode_create"]]];
    foreach ($discountCodes as $discountCode) {
        $rows[] = [
            ['text' => "❌", 'callback_data' => "discountcode_delete_{$discountCode['codeDiscount']}"],
            ['text' => "{$discountCode['codeDiscount']} ({$discountCode['price']}%)", 'callback_data' => "discountcode_show_{$discountCode['codeDiscount']}"],
        ];
    }
    $rows[] = [['text' => $textbotlang['keyboard']['backToShopMenu'], 'callback_data' => "shopmenu_open"]];
    $text = sprintf($textbotlang['Admin']['Discount']['discountManage'], count($discountCodes));
    return [$text, json_encode(['inline_keyboard' => $rows])];
}
$keyboard_Category_manage = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['addCategory']], ['text' => $textbotlang['keyboard']['deleteCategory']]],
        [['text' => $textbotlang['keyboard']['editCategoryMenu']]],
        [['text' => $textbotlang['keyboard']['backToShopMenu']]]
    ],
    'resize_keyboard' => true
]);
$keyboard_shop_manage = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['addProduct']], ['text' => $textbotlang['keyboard']['deleteProduct']]],
        [['text' => $textbotlang['keyboard']['editProduct']]],
        [['text' => $textbotlang['keyboard']['increaseGroupPrice']], ['text' => $textbotlang['keyboard']['decreaseGroupPrice']]],
        [['text' => $textbotlang['keyboard']['backToShopMenu']]]
    ],
    'resize_keyboard' => true
]);
if ($setting['inlinebtnmain'] == "oninline") {
    $confrimrolls = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['acceptRules'], 'callback_data' => "acceptrule"],
            ],
        ]
    ]);
} else {
    $confrimrolls = json_encode([
        'keyboard' => [
            [['text' => $textbotlang['keyboard']['acceptRules']]],
        ],
        'resize_keyboard' => true
    ]);
}
$request_contact = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['sendPhoneNumber'], 'request_contact' => true]],
        [['text' => $textbotlang['users']['backbtn']]]
    ],
    'resize_keyboard' => true
]);
$channelkeyboard = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['addChannel']], ['text' => $textbotlang['keyboard']['deleteChannel']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
if ($setting['inlinebtnmain'] == "oninline") {
    $backuser = json_encode([
        'inline_keyboard' => [
            [['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"]]
        ],
    ]);
} else {
    $backuser = json_encode([
        'keyboard' => [
            [['text' => $textbotlang['users']['backbtn']]]
        ],
        'resize_keyboard' => true,
    ]);
}
$backadmin = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true,
]);
//------------------  [ list panel ]----------------//
$namepanel = [];
    $allPanelRows = $pdo->query("SELECT * FROM marzban_panel ORDER BY display_order, id")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($allPanelRows as $row) {
        $namepanel[] = [$row['name_panel']];
    }
    $list_marzban_panel = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    foreach ($namepanel as $button) {
        $list_marzban_panel['keyboard'][] = [
            ['text' => $button[0]]
        ];
    }
    $list_marzban_panel['keyboard'][] = [
        ['text' => $textbotlang['Admin']['backAdminBtn']],
        ['text' => $textbotlang['Admin']['backMenuBtn']]
    ];
    $json_list_marzban_panel = json_encode($list_marzban_panel);
    //------------------  [ list panel inline ]----------------//
    $list_marzban_panel_edit_product = ['inline_keyboard' => []];
    foreach ($allPanelRows as $row) {
        $list_marzban_panel_edit_product['inline_keyboard'][] = [['text' => $row['name_panel'], 'callback_data' => 'locationedit_' . $row['code_panel']]];
    }
    $list_marzban_panel_edit_product['inline_keyboard'][] = [['text' => $textbotlang['keyboard']['allPanels'], 'callback_data' => 'locationedit_all']];
    $list_marzban_panel_edit_product['inline_keyboard'][] = [['text' => $textbotlang['keyboard']['backToPreviousMenu'], 'callback_data' => 'backproductadmin']];
    $list_marzban_panel_edit_product = json_encode($list_marzban_panel_edit_product);
//------------------  [ list channel ]----------------//
$list_channels = [];
    $stmt = $pdo->prepare("SELECT * FROM channels");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $list_channels[] = [$row['link']];
    }
    $list_channels_join = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    foreach ($list_channels as $button) {
        $list_channels_join['keyboard'][] = [
            ['text' => $button[0]]
        ];
    }
    $list_channels_join['keyboard'][] = [
        ['text' => $textbotlang['Admin']['backAdminBtn']],
        ['text' => $textbotlang['Admin']['backMenuBtn']]
    ];
    $list_channels_joins = json_encode($list_channels_join);
//------------------  [ list card ]----------------//
$list_card = [];
    $stmt = $pdo->prepare("SELECT * FROM card_number");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $list_card[] = [$row['cardnumber']];
    }
    $list_card_remove = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    foreach ($list_card as $button) {
        $list_card_remove['keyboard'][] = [
            ['text' => $button[0]]
        ];
    }
    $list_card_remove['keyboard'][] = [
        ['text' => $textbotlang['Admin']['backAdminBtn']],
        ['text' => $textbotlang['Admin']['backMenuBtn']]
    ];
    $list_card_remove = json_encode($list_card_remove);
//------------------  [ help list ]----------------//
    $helpRows = $pdo->query("SELECT * FROM help")->fetchAll(PDO::FETCH_ASSOC);
    $helpkey = [];
    foreach ($helpRows as $row) {
        $helpkey[] = [$row['name_os']];
    }
    $help_arrke = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    foreach ($helpkey as $button) {
        $help_arrke['keyboard'][] = [
            ['text' => $button[0]]
        ];
    }
    $help_arrke['keyboard'][] = [
        ['text' => $textbotlang['users']['backbtn']],
    ];
    $json_list_helpkey = json_encode($help_arrke);
//------------------  [ help list ]----------------//
$helpcwtgory = ['inline_keyboard' => []];
$datahelp = [];
$helpCategoryMap = [];
foreach ($helpRows as $result) {
    if (in_array($result['category'], $datahelp))
        continue;
    if ($result['category'] == null)
        continue;
    $datahelp[] = $result['category'];
    $catId = dechex(crc32($result['category']));
    $helpCategoryMap[$catId] = $result['category'];
    $helpcwtgory['inline_keyboard'][] = [
        ['text' => $result['category'], 'callback_data' => "helpctg_{$catId}"]
    ];
}
if ($setting['linkappstatus'] == "1") {
    $helpcwtgory['inline_keyboard'][] = [
        ['text' => $textbotlang['keyboard']['appDownloadLink'], 'callback_data' => "linkappdownlod"],
    ];
}
$helpcwtgory['inline_keyboard'][] = [
    ['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"],
];
$json_list_helpـcategory = json_encode($helpcwtgory);


//------------------  [ help app ]----------------//
$appRows = $pdo->query("SELECT * FROM app")->fetchAll(PDO::FETCH_ASSOC);
$helpapp = ['inline_keyboard' => []];
foreach ($appRows as $result) {
    $helpapp['inline_keyboard'][] = [
        ['text' => $result['name'], 'url' => $result['link']]
    ];
}
$helpapp['inline_keyboard'][] = [
    ['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"],
];
$json_list_helpـlink = json_encode($helpapp);
//------------------  [ help app admin ]----------------//
$helpappremove = ['keyboard' => [], 'resize_keyboard' => true];
foreach ($appRows as $result) {
    $helpappremove['keyboard'][] = [
        ['text' => $result['name']],
    ];
}
$helpappremove['keyboard'][] = [
    ['text' => $textbotlang['Admin']['backAdminBtn']],
];
$json_list_remove_helpـlink = json_encode($helpappremove);
//------------------  [ listpanelusers ]----------------//
$activePanelRows = array_filter($allPanelRows, fn($panel) => $panel['status'] == "active" && in_array($panel['agent'], [$users['agent'], "all"]));
$manualsellCounts = [];
if (in_array('Manualsale', array_column($activePanelRows, 'type'))) {
    foreach ($pdo->query("SELECT codepanel, COUNT(*) AS c FROM manualsell WHERE status = 'active' GROUP BY codepanel")->fetchAll(PDO::FETCH_ASSOC) as $msRow) {
        $manualsellCounts[$msRow['codepanel']] = (int) $msRow['c'];
    }
}
$list_marzban_panel_users = ['inline_keyboard' => []];
$countryRow = [];
foreach ($activePanelRows as $panel) {
    $hidden = json_decode((string) ($panel['hide_user'] ?? ''), true);
    if ((is_array($hidden) && in_array((string) $from_id, array_map('strval', $hidden), true))
        || ($panel['type'] === 'Manualsale' && empty($manualsellCounts[$panel['code_panel']]))) {
        continue;
    }
    $prefix = $users['step'] === 'getusernameinfo' ? 'locationnotuser_' : 'location_';
    $button = ['text' => n8Button($panel), 'callback_data' => $prefix . $panel['code_panel']];
    if (preg_match_all('/\X/u', $panel['name_panel']) > 12) {
        if ($countryRow) {
            $list_marzban_panel_users['inline_keyboard'][] = $countryRow;
            $countryRow = [];
        }
        $list_marzban_panel_users['inline_keyboard'][] = [$button];
        continue;
    }
    $countryRow[] = $button;
    if (count($countryRow) === 2) {
        $list_marzban_panel_users['inline_keyboard'][] = $countryRow;
        $countryRow = [];
    }
}
if ($countryRow) {
    $list_marzban_panel_users['inline_keyboard'][] = $countryRow;
}
$statusnote = false;
if ($setting['statusnamecustom'] == 'onnamecustom')
    $statusnote = true;
if ($setting['statusnoteforf'] == "0" && $users['agent'] == "f")
    $statusnote = false;
$list_marzban_panel_users['inline_keyboard'][] = nuroCommerceFooter($statusnote ? 'buyback' : 'backuser', $textbotlang);
$list_marzban_panel_user = json_encode($list_marzban_panel_users);


//------------------  [ listpanelusers omdhe ]----------------//
$list_marzban_panel_users_om = ['inline_keyboard' => []];
foreach ($activePanelRows as $result) {
    if ($result['hide_user'] != null and in_array($from_id, json_decode($result['hide_user'], true)))
        continue;
    $list_marzban_panel_users_om['inline_keyboard'][] = [
        ['text' => n8Button($result), 'callback_data' => "locationom_{$result['code_panel']}"]
    ];
}
$list_marzban_panel_users_om['inline_keyboard'][] = [
    ['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"],
];
$list_marzban_panel_userom = json_encode($list_marzban_panel_users_om);

//------------------  [ change location ]----------------//
$list_marzban_panel_users_change = ['inline_keyboard' => []];
if ($panelcount > 10) {
    $temp_row = [];
    foreach ($activePanelRows as $result) {
        if ($result['name_panel'] == $users['Processing_value_four'])
            continue;
        if ($result['hide_user'] != null && in_array($from_id, json_decode($result['hide_user'], true)))
            continue;

        $temp_row[] = ['text' => nuroCommercePanelLabel($result), 'callback_data' => "changelocselectlo-{$result['code_panel']}"];
        if (count($temp_row) == 2) {
            $list_marzban_panel_users_change['inline_keyboard'][] = $temp_row;
            $temp_row = [];
        }
    }
    if (!empty($temp_row)) {
        $list_marzban_panel_users_change['inline_keyboard'][] = $temp_row;
    }
} else {
    foreach ($activePanelRows as $result) {
        if ($result['name_panel'] == $users['Processing_value_four'])
            continue;
        if ($result['hide_user'] != null and in_array($from_id, json_decode($result['hide_user'], true)))
            continue;
        $list_marzban_panel_users_change['inline_keyboard'][] = [
            ['text' => nuroCommercePanelLabel($result), 'callback_data' => "changelocselectlo-{$result['code_panel']}"]
        ];
    }
}
$list_marzban_panel_users_change['inline_keyboard'][] = [
    ['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backorder"],
];
$list_marzban_panel_userschange = json_encode($list_marzban_panel_users_change);


//------------------  [ listpanelusers test ]----------------//
$trialPanels = [];
$trialChoices = [];
$trialRows = [];
foreach ($allPanelRows as $panel) {
    if (($panel['TestAccount'] ?? '') !== 'ONTestAccount' || ($panel['status'] ?? '') !== 'active'
        || !in_array($panel['agent'], [$users['agent'], 'all'], true)) {
        continue;
    }
    $hidden = array_map('strval', json_decode($panel['hide_user'] ?? '[]', true) ?: []);
    if (in_array((string) $from_id, $hidden, true)) {
        continue;
    }
    $code = (string) $panel['code_panel'];
    $trialPanels[$code] = $panel;
    $button = ['text' => n8Button($panel), 'callback_data' => "locationtest_$code"];
    if (preg_match_all('/\X/u', trim($panel['name_panel'])) > 12) {
        if ($trialChoices) {
            $trialRows[] = $trialChoices;
            $trialChoices = [];
        }
        $trialRows[] = [$button];
        continue;
    }
    $trialChoices[] = $button;
    if (count($trialChoices) === 2) {
        $trialRows[] = $trialChoices;
        $trialChoices = [];
    }
}
if ($trialChoices) {
    $trialRows[] = $trialChoices;
}
$trialRows[] = [['text' => ($users['lang'] ?? 'fa') === 'fa' ? '🏠 منوی اصلی' : $textbotlang['users']['backbtn'], 'callback_data' => 'backuser']];
$list_marzban_usertest = json_encode(['inline_keyboard' => $trialRows], JSON_UNESCAPED_UNICODE);

//--------------------------------------------------
    $product = [];
    $stmt = $pdo->prepare("SELECT * FROM product WHERE Location = :text or Location = '/all' ORDER BY display_order, id");
    $stmt->bindParam(':text', $text, PDO::PARAM_STR);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $product[] = [$row['name_product']];
    }
    $list_product = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    $list_product['keyboard'][] = [
        ['text' => $textbotlang['Admin']['backAdminBtn']],
    ];
    foreach ($product as $button) {
        $list_product['keyboard'][] = [
            ['text' => $button[0]]
        ];
    }
    $json_list_product_list_admin = json_encode($list_product);
$payment = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['payAndGetService'], 'callback_data' => "confirmandgetservice"]],
        [['text' => $textbotlang['keyboard']['registerDiscountCode'], 'callback_data' => "aptdc"]],
        [['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"]]
    ]
]);
$paymentom = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['payAndGetService'], 'callback_data' => "confirmandgetservice"]],
        [['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"]]
    ]
]);
$change_product = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['price']], ['text' => $textbotlang['keyboard']['volume']], ['text' => $textbotlang['keyboard']['time']]],
        [['text' => $textbotlang['keyboard']['productName']], ['text' => $textbotlang['keyboard']['userType']]],
        [['text' => $textbotlang['keyboard']['volumeResetType']], ['text' => $textbotlang['keyboard']['note']]],
        [['text' => $textbotlang['keyboard']['productLocation']], ['text' => $textbotlang['keyboard']['category']]],
        [['text' => $textbotlang['keyboard']['setInbound']], ['text' => $textbotlang['keyboard']['showFirstPurchase']]],
        [['text' => $textbotlang['keyboard']['productSaleStatus']]],
        [['text' => $textbotlang['keyboard']['hidePanel']], ['text' => $textbotlang['keyboard']['deleteAllHiddenPanels']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);

$keyboardprotocol = json_encode([
    'keyboard' => [
        [['text' => "vless"], ['text' => "vmess"], ['text' => "trojan"]],
        [['text' => "shadowsocks"]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$MethodUsername = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['usernameSequential']]],
        [['text' => $textbotlang['keyboard']['numericIdRandom']]],
        [['text' => $textbotlang['keyboard']['customUsername']]],
        [['text' => $textbotlang['keyboard']['customUsernameRandom']]],
        [['text' => $textbotlang['keyboard']['customTextRandom']]],
        [['text' => $textbotlang['keyboard']['customTextSequential']]],
        [['text' => $textbotlang['keyboard']['numericIdSequential']]],
        [['text' => $textbotlang['keyboard']['agentCustomTextSequential']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$panelPriceRows = [['customVolumePrice', 'extraVolumePrice'], ['extraTimePrice', 'customTimePrice']];
$panelLimitRows = [['minCustomVolume', 'maxCustomVolume'], ['minCustomTime', 'maxCustomTime']];
$panelTestRow = ['testServiceTime', 'testAccountVolume'];
$panelOptionRows = [
    'marzban' => [['manualCreateConfig', 'manageNodes'], ['panelName', 'deletePanel'], ['editPassword', 'editUsername'], ['editPanelUrl', 'setProtocolInbound'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], $panelTestRow, ...$panelPriceRows, ['changeLocationPrice'], ...$panelLimitRows, ['inboundDeactivate']],
    'marzneshin' => [['manualCreateConfig'], ['panelName', 'deletePanel'], ['editPassword', 'editUsername'], ['editPanelUrl', 'serviceSettings'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], $panelTestRow, ...$panelPriceRows, ['changeLocationPrice'], ...$panelLimitRows],
    'x-ui_single' => [['manualCreateConfig'], ['panelName', 'deletePanel'], ['editPassword', 'subLinkDomain'], ['editPanelUrl', 'setProtocolInbound'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], $panelTestRow, ...$panelPriceRows, ['changeLocationPrice'], ...$panelLimitRows],
    'hiddify' => [['manualCreateConfig'], ['panelName', 'deletePanel'], ['editPanelUrl', 'subLinkDomain'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], ['🔗 uuid admin'], $panelTestRow, ...$panelPriceRows, ['changeLocationPrice'], ...$panelLimitRows],
    'WGDashboard' => [['manualCreateConfig'], ['panelName', 'deletePanel'], ['editPassword'], ['editPanelUrl', 'setInboundId'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], $panelTestRow, ...$panelPriceRows, ['changeLocationPrice'], ...$panelLimitRows, ['inboundDeactivate']],
    'rebecca' => [['panelName', 'deletePanel'], ['editPassword'], ['editPanelUrl', 'setProtocolInbound'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], $panelTestRow, ...$panelPriceRows, ['changeLocationPrice'], ...$panelLimitRows, ['inboundDeactivate']],
    'ibsng' => [['panelName', 'deletePanel'], ['editPassword', 'editUsername'], ['editPanelUrl', 'setGroupName'], ['renewalMethod', 'usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], ...$panelPriceRows, ...$panelLimitRows],
    'mirza_agent' => [['panelName', 'deletePanel'], ['editPassword'], ['editPanelUrl', 'panelSetting'], ['accountCreateLimit', 'changeUserGroup'], ...$panelPriceRows, ...$panelLimitRows],
    'Manualsale' => [['panelName', 'deletePanel'], ['usernameMethod'], ['accountCreateLimit', 'changeUserGroup'], ['addConfig', 'deleteConfig'], ['editConfig']],
];
$panelOptionRows['mikrotik'] = $panelOptionRows['ibsng'];
$panelOptionRows['nexora'] = $panelOptionRows['rebecca'];
$panelOptionRows['wg_mate'] = $panelOptionRows['rebecca'];
$panelOptions = [];
foreach ($panelOptionRows as $panelType => $panelRows) {
    $panelKeyboardRows = [[['text' => $textbotlang['keyboard']['panelFeatureStatus']]]];
    foreach ($panelRows as $panelRow) {
        $panelKeyboardRows[] = array_map(fn($key) => ['text' => $textbotlang['keyboard'][$key] ?? $key], $panelRow);
    }
    $panelKeyboardRows[] = [['text' => $textbotlang['keyboard']['hidePanelForUser']]];
    $panelKeyboardRows[] = [['text' => $textbotlang['keyboard']['removeFromHiddenList']]];
    $panelKeyboardRows[] = [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]];
    $panelOptions[$panelType] = json_encode(['keyboard' => $panelKeyboardRows, 'resize_keyboard' => true]);
}
if ($setting['statussupportpv'] == "onpvsupport") {
    $supportoption = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['textbot']['faq'], 'callback_data' => "fqQuestions"],
                ['text' => $textbotlang['keyboard']['sendMessageToSupport'], 'url' => "https://t.me/{$setting['id_support']}"],
            ],
            [
                ['text' => $textbotlang['keyboard']['backToMainMenu'], 'callback_data' => "backuser"]
            ],

        ]
    ]);
} else {
    $supportoption = json_encode([
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['textbot']['faq'], 'callback_data' => "fqQuestions"],
                ['text' => $textbotlang['keyboard']['sendMessageToSupport'], 'callback_data' => "support"],
            ],
            [
                ['text' => $textbotlang['keyboard']['backToMainMenu'], 'callback_data' => "backuser"]
            ],

        ]
    ]);
}
$adminrule = json_encode([
    'keyboard' => [
        [['text' => "administrator"], ['text' => "Seller"], ['text' => "support"]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$helpedit = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['editName']], ['text' => $textbotlang['keyboard']['editDescription']]],
        [['text' => $textbotlang['keyboard']['editMedia']], ['text' => $textbotlang['keyboard']['editCategory']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$Methodextend = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['resetVolumeTime']]],
        [['text' => $textbotlang['keyboard']['addTimeVolumeNextMonth']]],
        [['text' => $textbotlang['keyboard']['resetTimeAddVolume']]],
        [['text' => $textbotlang['keyboard']['resetVolumeAddTime']]],
        [['text' => $textbotlang['keyboard']['addTimeConvertVolume']]],
        [['text' => $textbotlang['keyboard']['smartRenew']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$keyboardtimereset = json_encode([
    'keyboard' => [
        [['text' => "no_reset"], ['text' => "day"], ['text' => "week"]],
        [['text' => "month"], ['text' => "year"]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$keyboardtypepanel = json_encode([
    'inline_keyboard' => [
        [
            ['text' => $textbotlang['keyboard']['marzban'], 'callback_data' => "typepanel#marzban"],
            ['text' => $textbotlang['keyboard']['marzneshin'], 'callback_data' => "typepanel#marzneshin"]
        ],
        [
            ['text' => $textbotlang['keyboard']['passargadPanel'], 'callback_data' => "typepanel#pasarguard"],
            ['text' => $textbotlang['keyboard']['mirzaAgentPanel'], 'callback_data' => "typepanel#mirza_agent"]
        ],
        [
            ['text' => $textbotlang['keyboard']['panelTypeSanaei'], 'callback_data' => 'typepanel#x-ui_single'],
            ['text' => $textbotlang['keyboard']['manualSale'], 'callback_data' => 'typepanel#Manualsale']
        ],
        [
            ['text' => $textbotlang['keyboard']['hiddify'], 'callback_data' => 'typepanel#hiddify'],
            ['text' => "WGDashboard", 'callback_data' => 'typepanel#WGDashboard']
        ],
        [
            ['text' => "ibsng", 'callback_data' => 'typepanel#ibsng'],
            ['text' => $textbotlang['keyboard']['mikrotik'], 'callback_data' => 'typepanel#mikrotik']
        ],
        [
            ['text' => $textbotlang['keyboard']['rebecca'], 'callback_data' => 'typepanel#rebecca'],
            ['text' => "Nexora", 'callback_data' => 'typepanel#nexora']
        ],
        [
            ['text' => "WG-Mate", 'callback_data' => 'typepanel#wg_mate']
        ],
        [
            ['text' => $textbotlang['Admin']['backAdminBtn'], 'callback_data' => 'admin']
        ]
    ],
]);

$panelechekc = count(array_filter($allPanelRows, fn($panel) => $panel['MethodUsername'] == "agentCustomTextSequential"));
if ($setting['inlinebtnmain'] == "oninline") {
    $keyboardagent = [
        'inline_keyboard' => [
            [
                ['text' => $textbotlang['keyboard']['bulkPurchase'], 'callback_data' => "kharidanbuh"],
                ['text' => $textbotlang['keyboard']['selectCustomName'], 'callback_data' => "selectname"]
            ],
            [
                ['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"]
            ]
        ],
        'resize_keyboard' => true
    ];
    if ($panelechekc == 0) {
        unset($keyboardagent['inline_keyboard'][0][1]);
    }
} else {
    $keyboardagent = [
        'keyboard' => [
            [['text' => $textbotlang['keyboard']['bulkPurchase']], ['text' => $textbotlang['keyboard']['selectCustomName']]],
            [['text' => $textbotlang['users']['backbtn']]]
        ],
        'resize_keyboard' => true
    ];
    if ($panelechekc == 0) {
        unset($keyboardagent['keyboard'][0][1]);
    }
}
$keyboardagent = json_encode($keyboardagent);
$Swapinokey = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['setApi'], 'callback_data' => "paygwopt-setApi"]],
        [['text' => $textbotlang['keyboard']['cashbackIranPay1'], 'callback_data' => "paygwopt-cashbackIranPay1"], ['text' => $textbotlang['keyboard']['setEducationIranPay1'], 'callback_data' => "paygwopt-setEducationIranPay1"]],
        [['text' => $textbotlang['keyboard']['minAmountIranPay1'], 'callback_data' => "paygwopt-minAmountIranPay1"], ['text' => $textbotlang['keyboard']['maxAmountIranPay1'], 'callback_data' => "paygwopt-maxAmountIranPay1"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);

$tronnowpayments = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['minAmountCryptoOffline'], 'callback_data' => "paygwopt-minAmountCryptoOffline"], ['text' => $textbotlang['keyboard']['maxAmountCryptoOffline'], 'callback_data' => "paygwopt-maxAmountCryptoOffline"]],
        [['text' => $textbotlang['keyboard']['setEducationCryptoOffline'], 'callback_data' => "paygwopt-setEducationCryptoOffline"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$configedit = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['configDetails']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
$iranpaykeyboard = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['apiIranPay'], 'callback_data' => "paygwopt-apiIranPay"]],
        [['text' => $textbotlang['keyboard']['minAmountIranPay3'], 'callback_data' => "paygwopt-minAmountIranPay3"], ['text' => $textbotlang['keyboard']['maxAmountIranPay3'], 'callback_data' => "paygwopt-maxAmountIranPay3"]],
        [['text' => $textbotlang['keyboard']['cashbackIranPay3'], 'callback_data' => "paygwopt-cashbackIranPay3"]],
        [['text' => $textbotlang['keyboard']['setEducationIranPay3'], 'callback_data' => "paygwopt-setEducationIranPay3"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$abangatewaykeyboard = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['apiIranPay4'], 'callback_data' => "paygwopt-apiIranPay4"], ['text' => $textbotlang['keyboard']['endpointIranPay4'], 'callback_data' => "paygwopt-endpointIranPay4"]],
        [['text' => $textbotlang['keyboard']['minAmountIranPay4'], 'callback_data' => "paygwopt-minAmountIranPay4"], ['text' => $textbotlang['keyboard']['maxAmountIranPay4'], 'callback_data' => "paygwopt-maxAmountIranPay4"]],
        [['text' => $textbotlang['keyboard']['dailyLimitIranPay4'], 'callback_data' => "paygwopt-dailyLimitIranPay4"]],
        [['text' => $textbotlang['keyboard']['cashbackIranPay4'], 'callback_data' => "paygwopt-cashbackIranPay4"]],
        [['text' => $textbotlang['keyboard']['setEducationIranPay4'], 'callback_data' => "paygwopt-setEducationIranPay4"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$supportcenter = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['setSupportId']]],
        [['text' => $textbotlang['keyboard']['addDepartment']], ['text' => $textbotlang['keyboard']['deleteDepartment']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
//------------------  [ list departeman ]----------------//
$departeman = [];
    $stmt = $pdo->prepare("SELECT * FROM departman");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $departeman[] = [$row['name_departman']];
    }
    $departemans = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    foreach ($departeman as $button) {
        $departemans['keyboard'][] = [
            ['text' => $button[0]]
        ];
    }
    $departemans['keyboard'][] = [
        ['text' => $textbotlang['Admin']['backAdminBtn']],
        ['text' => $textbotlang['Admin']['backMenuBtn']]
    ];
    $departemanslist = json_encode($departemans);
// list departeman
$list_departman = ['inline_keyboard' => []];
    $stmt = $pdo->prepare("SELECT * FROM departman");
    $stmt->execute();
    while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $list_departman['inline_keyboard'][] = [
            ['text' => $result['name_departman'], 'callback_data' => "departman_{$result['id']}"]
        ];
    }
$list_departman['inline_keyboard'][] = [
    ['text' => $textbotlang['users']['backbtn'], 'callback_data' => "backuser"],
];
$list_departman = json_encode($list_departman);
$active_panell = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['botReports']]],
    ],
    'resize_keyboard' => true
]);
$keyboardlinkapp = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['addApp']], ['text' => $textbotlang['keyboard']['deleteApp']]],
        [['text' => $textbotlang['keyboard']['editApp']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']], ['text' => $textbotlang['Admin']['backMenuBtn']]]
    ],
    'resize_keyboard' => true
]);
function KeyboardProduct($location, $query, $pricediscount, $datakeyboard, $statuscustom = false, $backuser = "backuser", $valuetow = null, $customvolume = "customsellvolume", $queryParams = [], &$heading=null)
{
    global $pdo, $textbotlang, $from_id;
    $cards=[];
    $product = ['inline_keyboard' => []];
    $tiers = [[],[],[]];
    $stmt = $pdo->prepare($query);
    $stmt->execute($queryParams);
    if ($valuetow != null) {
        $valuetow = "-$valuetow";
    } else {
        $valuetow = "";
    }
    $countorder = null;
    while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hide_panel = json_decode($result['hide_panel'] ?? '', true);
        if (is_array($hide_panel) && in_array($location, $hide_panel))
            continue;
        if ($result['one_buy_status'] == "1") {
            if ($countorder === null) {
                $stmts2 = $pdo->prepare("SELECT COUNT(*) FROM invoice WHERE Status != 'Unpaid' AND id_user = :id_user");
                $stmts2->bindValue(':id_user', $from_id);
                $stmts2->execute();
                $countorder = (int) $stmts2->fetchColumn();
            }
            if ($countorder != 0)
                continue;
        }
        $result['price_product'] = str_starts_with($datakeyboard,'serviceextend') ? nrPrice($result['price_product'],$GLOBALS['user'])['total'] : nuroPurchasePrice($result['price_product'], 0, $pricediscount);
        $tier=n5Tier($result);
        $cards[$tier][]=$result;
        $result['name_product']=n5Plan($result,$location);
        if ($result['status_product'] == "disable" && str_starts_with($datakeyboard, "prodcutservice")) {
            $tiers[$tier][] = [
                ['text' => $result['name_product'] . " | " . $textbotlang['keyboard']['productSoldOut'], 'callback_data' => "productsoldout"]
            ];
            continue;
        }
        $tiers[$tier][] = [
            ['text' => $result['name_product'], 'callback_data' => "{$datakeyboard}{$result['code_product']}{$valuetow}"]
        ];
    }
    if($heading!==null){
        $heading=n7Server($location).n16Header(3);
        $days=array_unique(array_column(array_merge(...array_values($cards)),'Service_time'));
        $sameDays=count($days)===1;
        $sameTier=count($cards)===1;
        if($sameDays){
            $d=(int)reset($days);
            $heading.="\n📅 ".($d>0?n7Num($d).n5(' روز',$d===1?' day':' days',' дн.',' 天'):n5('بدون انقضا','No expiry','Бессрочно','永久'));
        }
        $heading.="\n\n<b>".($sameTier?[
            n5('🌱 اقتصادی','🌱 Economy','🌱 Эконом','🌱 基础'),
            n5('⚡ حرفه‌ای','⚡ Pro','⚡ Профи','⚡ 专业'),
            n5('💎 پلن‌های پریمیوم','💎 Premium plans','💎 Премиум','💎 高级套餐')
        ][array_key_first($cards)]:n5('انتخاب پلن','Choose a plan','Выберите тариф','选择套餐')).'</b>';
        if($sameDays)$heading.=n16Offers($cards,$tiers);
        $labels=[];
        foreach($cards as $t=>$group)foreach($group as $i=>$plan){
            $label=n5Plan($plan,$location,false,true,$sameDays,$sameTier).
                ($tiers[$t][$i][0]['callback_data']==='productsoldout'?' | '.$textbotlang['keyboard']['productSoldOut']:'');
            $tiers[$t][$i][0]['text']=$label;
            $labels[]=$label;
        }
        // Keep full amounts in the message when a compact row would be ambiguous or too wide.
        $counts=array_count_values($labels);
        $number=0;
        foreach($cards as $t=>$group)foreach($group as $i=>$plan){
            $label=$tiers[$t][$i][0]['text'];
            if($counts[$label]===1 && mb_strwidth($label,'UTF-8')<=28)continue;
            $key=n5('پلن ','Plan ','Тариф ','套餐 ').n7Num(++$number);
            $detail=$counts[$label]>1?' · '.htmlspecialchars(mb_substr($plan['name_product'],0,60),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'):'';
            $heading.="\n<b>".$key.'</b> · '.htmlspecialchars($label,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').$detail;
            $tiers[$t][$i][0]['text']=$key.' ┃ '.($tiers[$t][$i][0]['callback_data']==='productsoldout'?
                n5('ناموجود','Sold out','Нет мест','售罄'):n7Num(number_format($plan['price_product'])));
        }
    }
    if($heading!==null && !$cards && !$statuscustom)$heading=n9NoOffers($location);
    $product['inline_keyboard']=array_merge(...$tiers);
    if ($statuscustom)
        $product['inline_keyboard'][] = [['text' => $textbotlang['users']['customSellVolume']['title'], 'callback_data' => $customvolume]];
    $product['inline_keyboard'][] = nuroCommerceFooter($backuser, $textbotlang);
    return json_encode($product);
}

if (!function_exists('nuroCommerceDurationLabel')) {
    function nuroCommerceDurationLabel(int $days, string $lang = 'fa'): string
    {
        $labels = [
            'fa' => number_format($days) . ' روزه',
            'en' => number_format($days) . ' days',
            'ru' => number_format($days) . ' дн.',
            'zh' => number_format($days) . ' 天',
        ];
        return '🗓 ' . ($labels[$lang] ?? $labels['fa']);
    }
}

if (!function_exists('nuroCommerceCategoryLabel')) {
    function nuroCommerceCategoryLabel(string $label): string
    {
        $label = nuroShopDisplay($label, nuroUiLanguage());
        $v = mb_strtolower(trim($label), 'UTF-8');
        $rules = [
            ['/(?:اقتصادی|basic|economy|эконом|基础|基础版)/iu', '🥉'],
            ['/(?:حرفه.?ای|professional|pro\b|проф|专业)/iu', '💎'],
            ['/(?:پرمیوم|premium|پیشرفته|advanced|премиум|高级)/iu', '👑'],
            ['/(?:نامحدود|unlimited|безлим|无限)/iu', '♾️'],
            ['/(?:ویژه|اختصاصی|vip|special|спец|专属)/iu', '✨'],
        ];
        foreach ($rules as [$pattern, $emoji]) {
            if (preg_match($pattern, $v)) {
                if (preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $label)) return $label;
                return $emoji . ' ' . $label;
            }
        }
        if (preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $label)) return $label;
        return '📂 ' . $label;
    }
}
function n9NoOffers($location){
    return n7Server($location).n16Header(2)."\n\n".n5('فعلاً پلنی برای این سرور در دسترس نیست. لطفاً سرور دیگری انتخاب کنید.','No plans available. Please choose another server.','Тарифов пока нет. Выберите другой сервер.','暂无可用套餐，请选择其他服务器。');
}
function n9Fallback($location,$agent,$back,$month,&$heading,$days,$panel){
    global $textbotlang,$user;
    if(!$days){
        $heading=n9NoOffers($location);
        return json_encode(['inline_keyboard'=>[nuroCommerceFooter($back,$textbotlang)]]);
    }
    if($month===null && count($days)>1 && min(array_keys($days))>0){
        ksort($days,SORT_NUMERIC);
        $rows=[];
        foreach(array_keys($days) as $d){
            $rows[]=[['text'=>'📅 '.n7Num(nuroUiPlain(nuroCommerceDurationLabel($d,nuroUiLanguage()))),'callback_data'=>'productmonth_'.$d]];
        }
        $rows[]=nuroCommerceFooter($back,$textbotlang);
        $heading=n7Server($location).n16Header(2)."\n\n".n5('مدت اشتراک را انتخاب کنید.','Choose a duration.','Выберите срок.','请选择订阅时长。');
        return json_encode(['inline_keyboard'=>$rows]);
    }
    $sql="SELECT * FROM product WHERE (Location = :loc OR Location = '/all') AND agent = :agent";
    $params=[':loc'=>$location,':agent'=>$agent];
    if($month!==null){$sql.=" AND Service_time = :stime";$params[':stime']=$month;}
    $prefix=in_array(usernameMethodKey($panel['MethodUsername']),['customUsername','customUsernameRandom'],true)?'prodcutservices_':'prodcutservice_';
    return KeyboardProduct($location,$sql.' ORDER BY display_order, id',$user['pricediscount'],$prefix,false,$month===null?$back:'backproduct',null,'customsellvolume',$params,$heading);
}
function KeyboardCategory($location, $agent, $backuser = "backuser", $callbackPrefix = "categorynames_", $renewMonth = null, &$heading=null, $panel=null)
{
    global $pdo, $textbotlang;
    $renew = $callbackPrefix === 'extcategorynames_';
    $query = "SELECT category, status_product, hide_panel, Service_time, code_product FROM product
        WHERE (Location = :location OR Location = '/all') AND agent = :agent";
    if ($renew) {
        $query .= " AND one_buy_status = '0'";
    }
    $stmts = $pdo->prepare($query);
    $stmts->execute([':location' => $location, ':agent' => $agent]);
    $categoryCounts = [];
    $days=[];$durations=[];
    $shop=!$renew && $heading!==null && is_array($panel);
    foreach ($stmts->fetchAll(PDO::FETCH_ASSOC) as $catRow) {
        if($shop){
            if(!nuroPurchasePlanVisible($catRow,$location) || ($renewMonth!==null && (string)$renewMonth!==(string)$catRow['Service_time']))continue;
            $days[(int)$catRow['Service_time']]=true;
        }
        if ($renew && (!nuroPurchasePlanVisible($catRow, $location) || strlen($catRow['code_product']) > 44
            || ($renewMonth !== null && (string) $renewMonth !== (string) $catRow['Service_time']))) {
            continue;
        }
        $categoryCounts[mb_strtolower(trim((string) $catRow['category']), 'UTF-8')] = true;
    }
    $stmt = $pdo->prepare("SELECT * FROM category ORDER BY display_order, id");
    $stmt->execute();
    $list_category = ['inline_keyboard' => [],];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (empty($categoryCounts[mb_strtolower(trim((string) $row['remark']), 'UTF-8')]))
            continue;
        $label=n5Flag($location).' '.nuroCommerceCategoryLabel((string)$row['remark']);
        $short=null;
        if($heading!==null && preg_match('/(?<!\d)([0-9۰-۹]+)\s*(?:روزه?|days?|дн\.?|дней|天)\s*$/iu',trim($row['remark']),$m)){
            $d=(int)strtr($m[1],array_combine(preg_split('//u','۰۱۲۳۴۵۶۷۸۹',-1,PREG_SPLIT_NO_EMPTY),str_split('0123456789')));
            $short='📅 '.n7Num(nuroUiPlain(nuroCommerceDurationLabel($d,nuroUiLanguage())));
        }
        $durations[]=$short;
        $list_category['inline_keyboard'][] = [['text'=>$label,'callback_data'=>$callbackPrefix.$row['id']]];
    }
    if($shop && !$list_category['inline_keyboard']){
        return n9Fallback($location,$agent,$backuser,$renewMonth,$heading,$days,$panel);
    }
    if($heading!==null){
        $simple=!empty($durations)&&!in_array(null,$durations,true)&&count(array_unique($durations))===count($durations);
        if($simple)foreach($durations as $i=>$v)$list_category['inline_keyboard'][$i][0]['text']=$v;
        $heading=n7Server($location).n16Header(2)."\n\n".($simple?n5('مدت اشتراک را انتخاب کنید.','Choose a duration.','Выберите срок.','请选择订阅时长。'):$textbotlang['users']['sell']['selectCategory']);
    }
    $list_category['inline_keyboard'][] = nuroCommerceFooter($backuser, $textbotlang);
    return json_encode($list_category);
}

function keyboardTimeCategory($name_panel, $agent, $callback_data = "producttime_", $callback_data_back = "backuser", $statuscustomvolume = false, $statusbtnextend = false)
{
    global $pdo, $textbotlang, $users;
    $lang = nuroUiLanguage();
    if (!in_array($lang, ['fa', 'en', 'ru', 'zh'], true)) $lang = 'fa';
    $query = "SELECT Service_time, status_product, hide_panel, code_product FROM product
        WHERE (Location = :name_panel OR Location = '/all') AND agent = :agent";
    if ($statusbtnextend) {
        $query .= " AND one_buy_status = '0'";
    }
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':name_panel', $name_panel, PDO::PARAM_STR);
    $stmt->bindValue(':agent', $agent, PDO::PARAM_STR);
    $stmt->execute();
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($statusbtnextend) {
        $plans = array_filter($plans, fn($plan) => nuroPurchasePlanVisible($plan, $name_panel) && strlen($plan['code_product']) <= 44);
    }
    $montheproduct = array_unique(array_column($plans, 'Service_time'));
    $monthkeyboard = ['inline_keyboard' => []];
    if (in_array("1", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['1day'], 'callback_data' => "{$callback_data}1"]
        ];
    }
    if (in_array("7", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['7day'], 'callback_data' => "{$callback_data}7"]
        ];
    }
    if (in_array("31", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => nuroCommerceDurationLabel(31, $lang), 'callback_data' => "{$callback_data}31"]
        ];
    }
    if (in_array("30", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['1'], 'callback_data' => "{$callback_data}30"]
        ];
    }
    if (in_array("61", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => nuroCommerceDurationLabel(61, $lang), 'callback_data' => "{$callback_data}61"]
        ];
    }
    if (in_array("60", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['2'], 'callback_data' => "{$callback_data}60"]
        ];
    }
    if (in_array("91", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => nuroCommerceDurationLabel(91, $lang), 'callback_data' => "{$callback_data}91"]
        ];
    }
    if (in_array("90", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['3'], 'callback_data' => "{$callback_data}90"]
        ];
    }
    if (in_array("121", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => nuroCommerceDurationLabel(121, $lang), 'callback_data' => "{$callback_data}121"]
        ];
    }
    if (in_array("120", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['4'], 'callback_data' => "{$callback_data}120"]
        ];
    }
    if (in_array("181", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => nuroCommerceDurationLabel(181, $lang), 'callback_data' => "{$callback_data}181"]
        ];
    }
    if (in_array("180", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['6'], 'callback_data' => "{$callback_data}180"]
        ];
    }
    if (in_array("365", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['365'], 'callback_data' => "{$callback_data}365"]
        ];
    }
    if (in_array("0", $montheproduct)) {
        $monthkeyboard['inline_keyboard'][] = [
            ['text' => $textbotlang['common']['duration']['byVolume'], 'callback_data' => "{$callback_data}0"]
        ];
    }
    if ($statusbtnextend)
        $monthkeyboard['inline_keyboard'][] = [['text' => $textbotlang['keyboard']['renewCurrentPlan'], 'callback_data' => "exntedagei"]];
    if ($statuscustomvolume == true)
        $monthkeyboard['inline_keyboard'][] = [['text' => $textbotlang['users']['customSellVolume']['title'], 'callback_data' => "customsellvolume"]];
    $monthkeyboard['inline_keyboard'][] = nuroCommerceFooter($callback_data_back, $textbotlang);
    return json_encode($monthkeyboard);
}
$Startelegram = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['cashbackStar'], 'callback_data' => "paygwopt-cashbackStar"], ['text' => $textbotlang['keyboard']['setEducationStar'], 'callback_data' => "paygwopt-setEducationStar"]],
        [['text' => $textbotlang['keyboard']['minAmountStar'], 'callback_data' => "paygwopt-minAmountStar"], ['text' => $textbotlang['keyboard']['maxAmountStar'], 'callback_data' => "paygwopt-maxAmountStar"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$keyboardchangelimit = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['freeLimit']], ['text' => $textbotlang['keyboard']['generalLimit']]],
        [['text' => $textbotlang['keyboard']['resetAllUsersLimit']]],
        [['text' => $textbotlang['Admin']['backAdminBtn']]]
    ],
    'resize_keyboard' => true
]);
function KeyboardCategoryadmin()
{
    global $pdo, $textbotlang;
    $stmt = $pdo->prepare("SELECT * FROM category ORDER BY display_order, id");
    $stmt->execute();
    $list_category = [
        'keyboard' => [],
        'resize_keyboard' => true,
    ];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $list_category['keyboard'][] = [['text' => $row['remark']]];
    }
    $list_category['keyboard'][] = [
        ['text' => $textbotlang['Admin']['backAdminBtn']],
    ];
    return json_encode($list_category);
}
$nowpayment_setting_keyboard = json_encode([
    'inline_keyboard' => [
        [['text' => $textbotlang['keyboard']['apiNowPayment'], 'callback_data' => "paygwopt-apiNowPayment"]],
        [['text' => $textbotlang['keyboard']['cashbackNowPayment'], 'callback_data' => "paygwopt-cashbackNowPayment"], ['text' => $textbotlang['keyboard']['setEducationNowPayment'], 'callback_data' => "paygwopt-setEducationNowPayment"]],
        [['text' => $textbotlang['keyboard']['minAmountNowPayment'], 'callback_data' => "paygwopt-minAmountNowPayment"], ['text' => $textbotlang['keyboard']['maxAmountNowPayment'], 'callback_data' => "paygwopt-maxAmountNowPayment"]],
        nuroAdminNavigation('paygwlist'),
    ]
]);
$paymentGateways = [
    'card' => ['label' => $textbotlang['keyboard']['cartToCartGateway'], 'setting' => 'Cartstatus', 'on' => 'oncard', 'off' => 'offcard', 'keyboard' => $CartManage],
    'plisio' => ['label' => 'Plisio', 'setting' => 'nowpaymentstatus', 'on' => 'onnowpayment', 'off' => 'offnowpayment', 'keyboard' => $NowPaymentsManage],
    'nowpayment' => ['label' => 'NOWPayments', 'setting' => 'statusnowpayment', 'on' => '1', 'off' => '0', 'keyboard' => $nowpayment_setting_keyboard],
    'iranpay1' => ['label' => $textbotlang['keyboard']['iranPay1Label'], 'setting' => 'statusSwapWallet', 'on' => 'onSwapinoBot', 'off' => 'offSwapinoBot', 'keyboard' => $Swapinokey],
    'iranpay2' => ['label' => $textbotlang['keyboard']['iranPay2Label'], 'setting' => 'statustarnado', 'on' => 'onternado', 'off' => 'offternado', 'keyboard' => $trnado],
    'iranpay4' => ['label' => $textbotlang['keyboard']['iranPay4Label'], 'setting' => 'statusiranpay4', 'on' => 'oniranpay4', 'off' => 'offiranpay4', 'keyboard' => $abangatewaykeyboard],
    'iranpay3' => ['label' => $textbotlang['keyboard']['iranPay3Label'], 'setting' => 'statusiranpay3', 'on' => 'oniranpay3', 'off' => 'offiranpay3', 'keyboard' => $iranpaykeyboard],
    'aqayepardakht' => ['label' => $textbotlang['keyboard']['aqayePardakhtGateway'], 'setting' => 'statusaqayepardakht', 'on' => 'onaqayepardakht', 'off' => 'offaqayepardakht', 'keyboard' => $aqayepardakht],
    'zarinpal' => ['label' => $textbotlang['keyboard']['zarinPalGateway'], 'setting' => 'zarinpalstatus', 'on' => 'onzarinpal', 'off' => 'offzarinpal', 'keyboard' => $keyboardzarinpal],
    'variza' => ['label' => $textbotlang['keyboard']['varizaGateway'], 'setting' => 'variza_status', 'on' => 'onvariza', 'off' => 'offvariza', 'keyboard' => $keyboardvariza],
    'digi' => ['label' => $textbotlang['keyboard']['cryptoOfflinePayment'], 'setting' => 'digistatus', 'on' => 'ondigi', 'off' => 'offdigi', 'keyboard' => $tronnowpayments],
    'star' => ['label' => 'Star Telegram', 'setting' => 'statusstar', 'on' => '1', 'off' => '0', 'keyboard' => $Startelegram],
];
function paymentGatewaysKeyboard()
{
    global $paymentGateways, $textbotlang;
    $rows = [];
    foreach ($paymentGateways as $key => $gateway) {
        $mark = getPaySettingValue($gateway['setting'], $gateway['off']) == $gateway['on'] ? '✅' : '❌';
        $rows[] = ['text' => "$mark {$gateway['label']}", 'callback_data' => "paygw-$key"];
    }
    $rows = array_chunk($rows, 2);
    $rows[] = [['text' => '⚙️ تنظیمات مالی', 'callback_data' => 'paygwgeneral']];
    $rows[] = nuroAdminNavigation();
    return json_encode(['inline_keyboard' => $rows], JSON_UNESCAPED_UNICODE);
}
function nuroAdminFinanceSettings(): string
{
    global $textbotlang;
    return json_encode(['inline_keyboard' => [
        [
            ['text' => $textbotlang['keyboard']['minChargeBalance'], 'callback_data' => 'mainbalanceaccount'],
            ['text' => $textbotlang['keyboard']['maxChargeBalance'], 'callback_data' => 'maxbalanceaccount'],
        ],
        [['text' => $textbotlang['keyboard']['walletAddress'], 'callback_data' => 'walletaddress']],
        nuroAdminNavigation('paygwlist'),
    ]], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}
$Exception_auto_cart_keyboard = json_encode([
    'keyboard' => [
        [['text' => $textbotlang['keyboard']['excludeUser']], ['text' => $textbotlang['keyboard']['removeUserFromList']]],
        [['text' => $textbotlang['keyboard']['showUserList']]],
        [['text' => $textbotlang['keyboard']['addWhiteUser']], ['text' => $textbotlang['keyboard']['removeWhiteUser']]],
        [['text' => $textbotlang['keyboard']['showWhiteList']], ['text' => $textbotlang['keyboard']['autoConfirmModeBtn']]],
        [['text' => $textbotlang['keyboard']['backToCardSettings']]]
    ],
    'resize_keyboard' => true
]);
function keyboard_config($config_split, $id_invoice, $back_active = true)
{
    global $textbotlang;
    $keyboard_config = ['inline_keyboard' => []];
    $keyboard_config['inline_keyboard'][] = [
        ['text' => $textbotlang['keyboard']['config'], 'callback_data' => "none"],
        ['text' => $textbotlang['keyboard']['configName'], 'callback_data' => "none"],
    ];
    for ($i = 0; $i < count($config_split); $i++) {
        $config = $config_split[$i];
        $split_config = explode("://", $config);
        $type_prtocol = $split_config[0];
        $split_config = $split_config[1] ?? '';
        if (isBase64($split_config)) {
            $split_config = base64_decode($split_config);
        }
        if ($type_prtocol == "vmess") {
            $split_config = json_decode($split_config, true)['ps'] ?? '';
        } else {
            $parts = explode("#", $split_config);
            $split_config = $parts[1] ?? $parts[0];
        }
        $keyboard_config['inline_keyboard'][] = [
            ['text' => $textbotlang['keyboard']['getConfig'], 'callback_data' => "configget_{$id_invoice}_$i"],
            ['text' => urldecode($split_config), 'callback_data' => "none"],
        ];

    }
    $keyboard_config['inline_keyboard'][] = [['text' => $textbotlang['keyboard']['getAllConfigs'], 'callback_data' => "configget_$id_invoice" . "_1520"]];
    if ($back_active) {
        $keyboard_config['inline_keyboard'][] = [['text' => $textbotlang['users']['status']['backinfo'], 'callback_data' => "product_$id_invoice"]];
    }
    return json_encode($keyboard_config);
}
$keyboard_buy = json_encode([
    'inline_keyboard' => [
        [
            ['text' => $textbotlang['keyboard']['buySubscription'], 'callback_data' => 'buy'],
        ],
    ]
]);
$keyboard_stat = json_encode(['inline_keyboard' => [
    [['text'=>'نمای کلی','callback_data'=>'stat_all_bot','style'=>'primary','icon_custom_emoji_id'=>'5429363197909942892'],['text'=>'یک ساعت اخیر','callback_data'=>'hoursago_stat','icon_custom_emoji_id'=>'5778560317000782862']],
    [['text'=>'امروز','callback_data'=>'today_stat'],['text'=>'دیروز','callback_data'=>'yesterday_stat']],
    [['text'=>'ماه جاری','callback_data'=>'month_current_stat'],['text'=>'ماه قبل','callback_data'=>'month_old_stat']],
    [['text'=>'بازه دلخواه','callback_data'=>'view_stat_time','icon_custom_emoji_id'=>'5778560317000782862']],
    [['text'=>'بازگشت به مدیریت','callback_data'=>'nuro_stats_back','icon_custom_emoji_id'=>'5963223853231509569']]
]], JSON_UNESCAPED_UNICODE);
function keyboard_list_text($lang)
{
    global $textbotlang;
    $keyboard_text = ['inline_keyboard' => []];
    $keyboard_list_text = $textbotlang['bottext']['items'];
    $languages = [
        ['text' => ($lang == 'fa' ? "✅" : "") . $textbotlang['bottext']['langs']['fa'], 'callback_data' => "bt_lang:fa"],
        ['text' => ($lang == 'en' ? "✅" : "") . $textbotlang['bottext']['langs']['en'], 'callback_data' => "bt_lang:en"],
        ['text' => ($lang == 'ru' ? "✅" : "") . $textbotlang['bottext']['langs']['ru'], 'callback_data' => "bt_lang:ru"],
        ['text' => ($lang == 'zh' ? "✅" : "") . $textbotlang['bottext']['langs']['zh'], 'callback_data' => "bt_lang:zh"],
    ];
    $keyboard_text['inline_keyboard'] = array_chunk($languages, 2);
    $items = [];
    foreach ($keyboard_list_text as $data) {
        $items[] = ['text' => $data['label'], 'callback_data' => "bt_edit|$lang|{$data['key']}"];
    }
    array_push($keyboard_text['inline_keyboard'], ...array_chunk($items, 2));
    $keyboard_text['inline_keyboard'][] = nuroAdminNavigation();
    return json_encode($keyboard_text);
}
