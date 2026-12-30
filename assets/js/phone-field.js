// Phone field with a country picker (flag + dial code). The country is guessed
// from the visitor's own time zone and language, nothing is looked up online.
// Numbers pasted or autofilled with a dial code set the country by themselves.
(() => {
  const fields = document.querySelectorAll('[data-phone-field]');
  if (!fields.length) return;

  // ISO country + dial code, from WooCommerce's i18n/phone.php.
  const CODES = 'AD376 AE971 AF93 AG1 AI1 AL355 AM374 AO244 AR54 AS1 AT43 AU61 AW297 AX358 AZ994 BA387 BB1 BD880 BE32 BF226 BG359 BH973 BI257 BJ229 BL590 BM1 BN673 BO591 BQ599 BR55 BS1 BT975 BW267 BY375 BZ501 CA1 CC61 CD243 CF236 CG242 CH41 CI225 CK682 CL56 CM237 CN86 CO57 CR506 CU53 CV238 CW599 CX61 CY357 CZ420 DE49 DJ253 DK45 DM1 DO1 DZ213 EC593 EE372 EG20 EH212 ER291 ES34 ET251 FI358 FJ679 FK500 FM691 FO298 FR33 GA241 GB44 GD1 GE995 GF594 GG44 GH233 GI350 GL299 GM220 GN224 GP590 GQ240 GR30 GT502 GU1 GW245 GY592 HK852 HN504 HR385 HT509 HU36 ID62 IE353 IL972 IM44 IN91 IO246 IQ964 IR98 IS354 IT39 JE44 JM1 JO962 JP81 KE254 KG996 KH855 KI686 KM269 KN1 KP850 KR82 KW965 KY1 KZ7 LA856 LB961 LC1 LI423 LK94 LR231 LS266 LT370 LU352 LV371 LY218 MA212 MC377 MD373 ME382 MF590 MG261 MH692 MK389 ML223 MM95 MN976 MO853 MP1 MQ596 MR222 MS1 MT356 MU230 MV960 MW265 MX52 MY60 MZ258 NA264 NC687 NE227 NF672 NG234 NI505 NL31 NO47 NP977 NR674 NU683 NZ64 OM968 PA507 PE51 PF689 PG675 PH63 PK92 PL48 PM508 PN870 PR1 PS970 PT351 PW680 PY595 QA974 RE262 RO40 RS381 RU7 RW250 SA966 SB677 SC248 SD249 SE46 SG65 SH290 SI386 SJ47 SK421 SL232 SM378 SN221 SO252 SR597 SS211 ST239 SV503 SX599 SY963 SZ268 TC1 TD235 TG228 TH66 TJ992 TK690 TL670 TM993 TN216 TO676 TR90 TT1 TV688 TW886 TZ255 UA380 UG256 US1 UY598 UZ998 VA39 VC1 VE58 VG1 VI1 VN84 VU678 WF681 WS685 XK383 YE967 YT262 ZA27 ZM260 ZW263';
  // ISO country: its time zones, from the IANA zone.tab, plus older names some browsers still report.
  const ZONES = 'AD:Europe/Andorra AE:Asia/Dubai AF:Asia/Kabul AG:America/Antigua AI:America/Anguilla AL:Europe/Tirane AM:Asia/Yerevan AO:Africa/Luanda AR:America/Argentina/Buenos_Aires,America/Argentina/Cordoba,America/Argentina/Salta,America/Argentina/Jujuy,America/Argentina/Tucuman,America/Argentina/Catamarca,America/Argentina/La_Rioja,America/Argentina/San_Juan,America/Argentina/Mendoza,America/Argentina/San_Luis,America/Argentina/Rio_Gallegos,America/Argentina/Ushuaia,America/Buenos_Aires AS:Pacific/Pago_Pago AT:Europe/Vienna AU:Australia/Lord_Howe,Antarctica/Macquarie,Australia/Hobart,Australia/Melbourne,Australia/Sydney,Australia/Broken_Hill,Australia/Brisbane,Australia/Lindeman,Australia/Adelaide,Australia/Darwin,Australia/Perth,Australia/Eucla AW:America/Aruba AX:Europe/Mariehamn AZ:Asia/Baku BA:Europe/Sarajevo BB:America/Barbados BD:Asia/Dhaka BE:Europe/Brussels BF:Africa/Ouagadougou BG:Europe/Sofia BH:Asia/Bahrain BI:Africa/Bujumbura BJ:Africa/Porto-Novo BL:America/St_Barthelemy BM:Atlantic/Bermuda BN:Asia/Brunei BO:America/La_Paz BQ:America/Kralendijk BR:America/Noronha,America/Belem,America/Fortaleza,America/Recife,America/Araguaina,America/Maceio,America/Bahia,America/Sao_Paulo,America/Campo_Grande,America/Cuiaba,America/Santarem,America/Porto_Velho,America/Boa_Vista,America/Manaus,America/Eirunepe,America/Rio_Branco BS:America/Nassau BT:Asia/Thimphu BW:Africa/Gaborone BY:Europe/Minsk BZ:America/Belize CA:America/St_Johns,America/Halifax,America/Glace_Bay,America/Moncton,America/Goose_Bay,America/Blanc-Sablon,America/Toronto,America/Iqaluit,America/Atikokan,America/Winnipeg,America/Resolute,America/Rankin_Inlet,America/Regina,America/Swift_Current,America/Edmonton,America/Cambridge_Bay,America/Inuvik,America/Vancouver,America/Creston,America/Dawson_Creek,America/Fort_Nelson,America/Whitehorse,America/Dawson CC:Indian/Cocos CD:Africa/Kinshasa,Africa/Lubumbashi CF:Africa/Bangui CG:Africa/Brazzaville CH:Europe/Zurich CI:Africa/Abidjan CK:Pacific/Rarotonga CL:America/Santiago,America/Coyhaique,America/Punta_Arenas,Pacific/Easter CM:Africa/Douala CN:Asia/Shanghai,Asia/Urumqi,Asia/Chongqing CO:America/Bogota CR:America/Costa_Rica CU:America/Havana CV:Atlantic/Cape_Verde CW:America/Curacao CX:Indian/Christmas CY:Asia/Nicosia,Asia/Famagusta CZ:Europe/Prague DE:Europe/Berlin,Europe/Busingen DJ:Africa/Djibouti DK:Europe/Copenhagen DM:America/Dominica DO:America/Santo_Domingo DZ:Africa/Algiers EC:America/Guayaquil,Pacific/Galapagos EE:Europe/Tallinn EG:Africa/Cairo EH:Africa/El_Aaiun ER:Africa/Asmara ES:Europe/Madrid,Africa/Ceuta,Atlantic/Canary ET:Africa/Addis_Ababa FI:Europe/Helsinki FJ:Pacific/Fiji FK:Atlantic/Stanley FM:Pacific/Chuuk,Pacific/Pohnpei,Pacific/Kosrae FO:Atlantic/Faroe,Atlantic/Faeroe FR:Europe/Paris GA:Africa/Libreville GB:Europe/London GD:America/Grenada GE:Asia/Tbilisi GF:America/Cayenne GG:Europe/Guernsey GH:Africa/Accra GI:Europe/Gibraltar GL:America/Nuuk,America/Danmarkshavn,America/Scoresbysund,America/Thule,America/Godthab GM:Africa/Banjul GN:Africa/Conakry GP:America/Guadeloupe GQ:Africa/Malabo GR:Europe/Athens GT:America/Guatemala GU:Pacific/Guam GW:Africa/Bissau GY:America/Guyana HK:Asia/Hong_Kong HN:America/Tegucigalpa HR:Europe/Zagreb HT:America/Port-au-Prince HU:Europe/Budapest ID:Asia/Jakarta,Asia/Pontianak,Asia/Makassar,Asia/Jayapura IE:Europe/Dublin IL:Asia/Jerusalem IM:Europe/Isle_of_Man IN:Asia/Kolkata,Asia/Calcutta IO:Indian/Chagos IQ:Asia/Baghdad IR:Asia/Tehran IS:Atlantic/Reykjavik IT:Europe/Rome JE:Europe/Jersey JM:America/Jamaica JO:Asia/Amman JP:Asia/Tokyo KE:Africa/Nairobi KG:Asia/Bishkek KH:Asia/Phnom_Penh KI:Pacific/Tarawa,Pacific/Kanton,Pacific/Kiritimati KM:Indian/Comoro KN:America/St_Kitts KP:Asia/Pyongyang KR:Asia/Seoul KW:Asia/Kuwait KY:America/Cayman KZ:Asia/Almaty,Asia/Qyzylorda,Asia/Qostanay,Asia/Aqtobe,Asia/Aqtau,Asia/Atyrau,Asia/Oral LA:Asia/Vientiane LB:Asia/Beirut LC:America/St_Lucia LI:Europe/Vaduz LK:Asia/Colombo LR:Africa/Monrovia LS:Africa/Maseru LT:Europe/Vilnius LU:Europe/Luxembourg LV:Europe/Riga LY:Africa/Tripoli MA:Africa/Casablanca MC:Europe/Monaco MD:Europe/Chisinau ME:Europe/Podgorica MF:America/Marigot MG:Indian/Antananarivo MH:Pacific/Majuro,Pacific/Kwajalein MK:Europe/Skopje ML:Africa/Bamako MM:Asia/Yangon,Asia/Rangoon MN:Asia/Ulaanbaatar,Asia/Hovd MO:Asia/Macau MP:Pacific/Saipan MQ:America/Martinique MR:Africa/Nouakchott MS:America/Montserrat MT:Europe/Malta MU:Indian/Mauritius MV:Indian/Maldives MW:Africa/Blantyre MX:America/Mexico_City,America/Cancun,America/Merida,America/Monterrey,America/Matamoros,America/Chihuahua,America/Ciudad_Juarez,America/Ojinaga,America/Mazatlan,America/Bahia_Banderas,America/Hermosillo,America/Tijuana MY:Asia/Kuala_Lumpur,Asia/Kuching MZ:Africa/Maputo NA:Africa/Windhoek NC:Pacific/Noumea NE:Africa/Niamey NF:Pacific/Norfolk NG:Africa/Lagos NI:America/Managua NL:Europe/Amsterdam NO:Europe/Oslo NP:Asia/Kathmandu,Asia/Katmandu NR:Pacific/Nauru NU:Pacific/Niue NZ:Pacific/Auckland,Pacific/Chatham OM:Asia/Muscat PA:America/Panama PE:America/Lima PF:Pacific/Tahiti,Pacific/Marquesas,Pacific/Gambier PG:Pacific/Port_Moresby,Pacific/Bougainville PH:Asia/Manila PK:Asia/Karachi PL:Europe/Warsaw PM:America/Miquelon PN:Pacific/Pitcairn PR:America/Puerto_Rico PS:Asia/Gaza,Asia/Hebron PT:Europe/Lisbon,Atlantic/Madeira,Atlantic/Azores PW:Pacific/Palau PY:America/Asuncion QA:Asia/Qatar RE:Indian/Reunion RO:Europe/Bucharest RS:Europe/Belgrade RU:Europe/Kaliningrad,Europe/Moscow,Europe/Kirov,Europe/Volgograd,Europe/Astrakhan,Europe/Saratov,Europe/Ulyanovsk,Europe/Samara,Asia/Yekaterinburg,Asia/Omsk,Asia/Novosibirsk,Asia/Barnaul,Asia/Tomsk,Asia/Novokuznetsk,Asia/Krasnoyarsk,Asia/Irkutsk,Asia/Chita,Asia/Yakutsk,Asia/Khandyga,Asia/Vladivostok,Asia/Ust-Nera,Asia/Magadan,Asia/Sakhalin,Asia/Srednekolymsk,Asia/Kamchatka,Asia/Anadyr RW:Africa/Kigali SA:Asia/Riyadh SB:Pacific/Guadalcanal SC:Indian/Mahe SD:Africa/Khartoum SE:Europe/Stockholm SG:Asia/Singapore SH:Atlantic/St_Helena SI:Europe/Ljubljana SJ:Arctic/Longyearbyen SK:Europe/Bratislava SL:Africa/Freetown SM:Europe/San_Marino SN:Africa/Dakar SO:Africa/Mogadishu SR:America/Paramaribo SS:Africa/Juba ST:Africa/Sao_Tome SV:America/El_Salvador SX:America/Lower_Princes SY:Asia/Damascus SZ:Africa/Mbabane TC:America/Grand_Turk TD:Africa/Ndjamena TG:Africa/Lome TH:Asia/Bangkok TJ:Asia/Dushanbe TK:Pacific/Fakaofo TL:Asia/Dili TM:Asia/Ashgabat TN:Africa/Tunis TO:Pacific/Tongatapu TR:Europe/Istanbul,Asia/Istanbul TT:America/Port_of_Spain TV:Pacific/Funafuti TW:Asia/Taipei TZ:Africa/Dar_es_Salaam UA:Europe/Simferopol,Europe/Kyiv,Europe/Kiev UG:Africa/Kampala US:America/New_York,America/Detroit,America/Kentucky/Louisville,America/Kentucky/Monticello,America/Indiana/Indianapolis,America/Indiana/Vincennes,America/Indiana/Winamac,America/Indiana/Marengo,America/Indiana/Petersburg,America/Indiana/Vevay,America/Chicago,America/Indiana/Tell_City,America/Indiana/Knox,America/Menominee,America/North_Dakota/Center,America/North_Dakota/New_Salem,America/North_Dakota/Beulah,America/Denver,America/Boise,America/Phoenix,America/Los_Angeles,America/Anchorage,America/Juneau,America/Sitka,America/Metlakatla,America/Yakutat,America/Nome,America/Adak,Pacific/Honolulu,America/Indianapolis UY:America/Montevideo UZ:Asia/Samarkand,Asia/Tashkent VA:Europe/Vatican VC:America/St_Vincent VE:America/Caracas VG:America/Tortola VI:America/St_Thomas VN:Asia/Ho_Chi_Minh,Asia/Saigon VU:Pacific/Efate WF:Pacific/Wallis WS:Pacific/Apia YE:Asia/Aden YT:Indian/Mayotte ZA:Africa/Johannesburg ZM:Africa/Lusaka ZW:Africa/Harare';
  // Order of the flags in assets/images/flags/flags.webp (intl-tel-input 29.5.13, MIT), two letters each.
  const FLAGS = 'ACADAEAFAGAIALAMAOARASATAUAWAXAZBABBBDBEBFBGBHBIBJBLBMBNBOBQBRBSBTBWBYBZCACCCDCFCGCHCICKCLCMCNCOCRCUCVCWCXCYCZDEDJDKDMDODZECEEEGEHERESETFIFJFKFMFOFRGAGBGDGEGFGGGHGIGLGMGNGPGQGRGTGUGWGYHKHNHRHTHUIDIEILIMINIOIQIRISITJEJMJOJPKEKGKHKIKMKNKPKRKWKYKZLALBLCLILKLRLSLTLULVLYMAMCMDMEMFMGMHMKMLMMMNMOMPMQMRMSMTMUMVMWMXMYMZNANCNENFNGNINLNONPNRNUNZOMPAPEPFPGPHPKPLPMPRPSPTPWPYQARERORSRURWSASBSCSDSESGSHSISJSKSLSMSNSOSRSSSTSVSXSYSZTCTDTGTHTJTKTLTMTNTOTRTTTVTWTZUAUGUSUYUZVAVCVEVGVIVNVUWFWSXKYEYTZAZMZW'.match(/../g);
  // Which country a shared dial code means when nothing else says so.
  const MAIN = { 1: 'US', 7: 'RU', 39: 'IT', 44: 'GB', 47: 'NO', 61: 'AU', 212: 'MA', 262: 'RE', 358: 'FI', 590: 'GP', 599: 'CW' };
  // Countries where the leading 0 is part of the number, so it stays.
  const KEEP_ZERO = ['IT', 'VA', 'SM', 'CI', 'CG', 'GA', 'BJ'];
  const ALIASES = { TR: 'turkey turkiye', GB: 'uk england scotland wales britain', US: 'usa america', AE: 'uae emirates', KR: 'korea', CZ: 'czech republic', NL: 'holland', HK: 'hong kong', MO: 'macau', CI: 'ivory coast', MK: 'macedonia' };

  const names = (() => {
    try { return new Intl.DisplayNames(['en'], { type: 'region' }); } catch (e) { return null; }
  })();
  const plain = text => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  const setFlag = (element, iso) => {
    element.style.setProperty('--flag', FLAGS.indexOf(iso));
    element.classList.toggle('is-empty', !FLAGS.includes(iso));
  };

  const countries = CODES.split(' ').map(entry => {
    const iso = entry.slice(0, 2);
    const name = (names && names.of(iso)) || iso;
    return { iso, code: entry.slice(2), name, find: plain(`${name} ${iso} ${ALIASES[iso] || ''}`) };
  }).sort((a, b) => a.name.localeCompare(b.name));
  const byIso = Object.fromEntries(countries.map(country => [country.iso, country]));

  const detect = () => {
    let zone = '';
    try { zone = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (e) { /* Language decides below. */ }
    const match = zone && ZONES.split(' ').find(entry => entry.slice(3).split(',').includes(zone));
    if (match) return match.slice(0, 2);
    const region = (navigator.languages || [navigator.language || ''])
      .map(language => (language.match(/-([A-Z]{2})\b/) || [])[1])
      .find(iso => byIso[iso]);
    return region || 'US';
  };
  const detected = detect();

  fields.forEach((field, n) => {
    const input = field.querySelector('input[type="tel"]');
    const form = input.form;
    let country = byIso[detected];

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'phone-country';
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    button.innerHTML = '<span class="phone-flag" aria-hidden="true"></span><span class="phone-code"></span><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    field.prepend(button);

    const panel = document.createElement('div');
    panel.className = 'phone-panel';
    panel.hidden = true;
    const listId = `phone-list-${n}`;
    panel.innerHTML = `<input type="text" class="phone-search" placeholder="Search country" aria-label="Search country" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-controls="${listId}" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="done"><ul id="${listId}" role="listbox" aria-label="Country"></ul><p hidden>No country found.</p>`;
    field.append(panel);
    const search = panel.querySelector('input');
    const list = panel.querySelector('ul');
    const none = panel.querySelector('p');
    let active = null;

    const digits = () => input.value.replace(/\D/g, '');
    const national = () => {
      let number = digits();
      // Saved numbers sometimes carry the dial code without a plus.
      if (number.startsWith(country.code) && number.length >= country.code.length + 9) number = number.slice(country.code.length);
      if (!KEEP_ZERO.includes(country.iso)) number = number.replace(/^0/, '');
      return number;
    };
    const check = () => {
      const size = national().length;
      const bad = input.value.trim() !== '' && (size < 5 || size + country.code.length > 15);
      input.setCustomValidity(bad ? 'Please check your phone number.' : '');
    };

    const setCountry = next => {
      country = next;
      setFlag(button.querySelector('.phone-flag'), country.iso);
      button.querySelector('.phone-code').textContent = `+${country.code}`;
      button.setAttribute('aria-label', `Country code: ${country.name}, +${country.code}`);
      field.style.setProperty('--phone-code-size', `${country.code.length + 1}ch`);
      check();
    };

    // "+90 532…" or "0090 532…": move the dial code into the picker.
    const readDialCode = () => {
      const value = input.value.trim();
      if (!/^(\+|00)/.test(value)) return;
      const number = value.replace(/^(\+|00)/, '').replace(/^\D+/, '');
      const compact = number.replace(/\D/g, '');
      for (let size = 3; size > 0; size -= 1) {
        const code = compact.slice(0, size);
        const matches = code.length === size ? countries.filter(item => item.code === code) : [];
        if (matches.length) {
          let left = size;
          let rest = number;
          while (left > 0) {
            if (/\d/.test(rest[0])) left -= 1;
            rest = rest.slice(1);
          }
          if (country.code !== code) setCountry(byIso[MAIN[code]] || matches[0]);
          input.value = rest.replace(/^[\s.-]*(\(0\))?[\s.-]*/, '');
          return;
        }
      }
    };

    const setActive = item => {
      active?.classList.remove('is-active');
      active = item || null;
      if (!active) {
        search.removeAttribute('aria-activedescendant');
        return;
      }
      active.classList.add('is-active');
      search.setAttribute('aria-activedescendant', active.id);
      // Scroll the list only, never the page behind it.
      if (active.offsetTop < list.scrollTop) list.scrollTop = active.offsetTop;
      else if (active.offsetTop + active.offsetHeight > list.scrollTop + list.clientHeight) list.scrollTop = active.offsetTop + active.offsetHeight - list.clientHeight;
    };

    const render = () => {
      const query = plain(search.value.trim()).replace(/^\+/, '');
      const local = byIso[detected];
      const found = countries.filter(item => !query || item.find.includes(query) || item.code.startsWith(query));
      const sorted = query
        ? found.sort((a, b) => Number(!a.find.startsWith(query)) - Number(!b.find.startsWith(query)) || a.name.localeCompare(b.name))
        : [local, ...found.filter(item => item !== local)];
      list.replaceChildren(...sorted.map(item => {
        const option = document.createElement('li');
        option.id = `${listId}-${item.iso}`;
        option.dataset.iso = item.iso;
        option.setAttribute('role', 'option');
        option.setAttribute('aria-selected', String(item === country));
        [['phone-flag', ''], ['phone-name', item.name], ['phone-code', `+${item.code}`]].forEach(([name, text]) => {
          const part = document.createElement('span');
          part.className = name;
          part.textContent = text;
          if (name === 'phone-flag') {
            part.setAttribute('aria-hidden', 'true');
            setFlag(part, item.iso);
          }
          option.append(part);
        });
        return option;
      }));
      none.hidden = sorted.length > 0;
      list.scrollTop = 0;
      setActive(query ? list.firstElementChild : list.querySelector('[aria-selected="true"]'));
    };

    const close = focus => {
      if (panel.hidden) return;
      panel.hidden = true;
      button.setAttribute('aria-expanded', 'false');
      focus?.focus({ preventScroll: true });
    };
    const open = () => {
      search.value = '';
      panel.hidden = false;
      button.setAttribute('aria-expanded', 'true');
      render();
      panel.scrollIntoView({ block: 'nearest' });
      // On a touchscreen the keyboard would cover the list, so it waits for a tap.
      if (!window.matchMedia('(pointer: coarse)').matches) search.focus({ preventScroll: true });
    };
    const choose = option => {
      if (!option) return;
      setCountry(byIso[option.dataset.iso]);
      close(input);
    };

    button.addEventListener('click', () => (panel.hidden ? open() : close()));
    button.addEventListener('keydown', event => {
      if (event.key === 'ArrowDown' && panel.hidden) {
        event.preventDefault();
        open();
      }
    });
    list.addEventListener('click', event => choose(event.target.closest('li')));
    search.addEventListener('input', event => {
      event.stopPropagation();
      render();
    });
    search.addEventListener('change', event => event.stopPropagation());
    search.addEventListener('keydown', event => {
      if (event.key === 'ArrowDown') setActive(active?.nextElementSibling || list.firstElementChild);
      else if (event.key === 'ArrowUp') setActive(active?.previousElementSibling || list.lastElementChild);
      else if (event.key === 'Enter') choose(active);
      else return;
      event.preventDefault();
    });
    field.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !panel.hidden) {
        event.stopPropagation(); // Closes the list, not the whole pop-up.
        close(button);
      }
    });
    field.addEventListener('focusout', event => {
      if (event.relatedTarget && !field.contains(event.relatedTarget)) close();
    });
    document.addEventListener('pointerdown', event => {
      if (!field.contains(event.target)) close();
    });

    ['input', 'change'].forEach(type => input.addEventListener(type, () => {
      readDialCode();
      check();
    }));

    // Send the full international number, so it can be dialed or opened in WhatsApp as is.
    form?.addEventListener('formdata', event => {
      if (!digits()) return;
      event.formData.set('phone', `+${country.code} ${national()}`);
      event.formData.set('phone_country', country.iso);
    });
    form?.addEventListener('guided:reset', () => {
      close();
      setCountry(byIso[detected]);
    });

    setCountry(country);
  });
})();
