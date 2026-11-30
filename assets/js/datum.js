document.querySelectorAll('form').forEach(function (form) {
    const atvetel = form.querySelector('input[name="atvetel"]');
    const leadas = form.querySelector('input[name="leadas"]');
    if (!atvetel || !leadas || typeof flatpickr === 'undefined') {
        return;
    }

    function mezo(eredeti, felirat) {
        const uj = document.createElement('input');
        uj.type = 'text';
        uj.className = 'datum-mezo';
        uj.placeholder = felirat;
        uj.required = eredeti.required;
        uj.autocomplete = 'off';
        eredeti.type = 'hidden';
        eredeti.after(uj);
        return uj;
    }

    const atvetelMezo = mezo(atvetel, 'Átvétel napja');
    const leadasMezo = mezo(leadas, 'Leadás napja');

    function kiir(datumok, szoveg, fp) {
        atvetelMezo.value = datumok[0] ? fp.formatDate(datumok[0], 'Y. m. d.') : '';
        leadasMezo.value = datumok[1] ? fp.formatDate(datumok[1], 'Y. m. d.') : '';
    }

    const kezdo = [atvetel.value, leadas.value].filter(function (d) { return d !== ''; });

    const naptar = flatpickr(atvetelMezo, {
        mode: 'range',
        locale: 'hu',
        dateFormat: 'Y-m-d',
        minDate: atvetel.min || null,
        defaultDate: kezdo,
        showMonths: window.innerWidth > 760 ? 2 : 1,
        disableMobile: true,
        onReady: kiir,
        onValueUpdate: kiir,
        onChange: function (datumok, szoveg, fp) {
            atvetel.value = datumok[0] ? fp.formatDate(datumok[0], 'Y-m-d') : '';
            leadas.value = datumok[1] ? fp.formatDate(datumok[1], 'Y-m-d') : '';
            kiir(datumok, szoveg, fp);
            if (datumok.length === 2) {
                atvetel.dispatchEvent(new Event('change'));
                leadas.dispatchEvent(new Event('change'));
            }
        },
        onOpen: kiir,
        onClose: function (datumok) {
            if (datumok.length === 1) {
                naptar.setDate(kezdo.length === 2 ? kezdo : [], false);
                atvetel.value = kezdo[0] || '';
                leadas.value = kezdo[1] || '';
                kiir(naptar.selectedDates, '', naptar);
            } else {
                kezdo.length = 0;
                datumok.forEach(function (d) { kezdo.push(naptar.formatDate(d, 'Y-m-d')); });
            }
        }
    });

    leadasMezo.setAttribute('readonly', 'readonly');
    leadasMezo.addEventListener('click', function () {
        naptar.open(undefined, leadasMezo);
    });
    leadasMezo.addEventListener('focus', function () {
        naptar.open(undefined, leadasMezo);
    });
});

document.querySelectorAll('input[type="date"]').forEach(function (mezo) {
    if (typeof flatpickr === 'undefined') {
        return;
    }
    mezo.type = 'text';
    flatpickr(mezo, {
        locale: 'hu',
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'Y. m. d.',
        altInputClass: 'datum-mezo',
        allowInput: true,
        disableMobile: true,
        minDate: mezo.min || null,
        maxDate: mezo.max || null,
        onOpen: function (datumok, szoveg, fp) {
            if (datumok.length === 0 && fp.config.maxDate && fp.config.maxDate < new Date()) {
                fp.jumpToDate(fp.config.maxDate);
            }
        }
    });
});
