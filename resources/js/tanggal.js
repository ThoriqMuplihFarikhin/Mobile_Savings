/**
 * Picker tanggal (mobile-friendly sheet) dengan Flatpickr sebagai engine kalender.
 * Nilai ke server tetap Y-m-d / Y-m (rentang: "Y-m-d s/d Y-m-d").
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('pickerTanggal', (konfig) => ({
        fp: null,
        flatpickr: null,
        terbuka: false,
        draft: '',
        nilai: '',
        legendaSiap: false,

        async mulai() {
            const [{ default: flatpickr }, { default: bahasa }] = await Promise.all([
                import('flatpickr'),
                import('flatpickr/dist/l10n/id.js'),
            ]);

            this.flatpickr = flatpickr;
            const nilaiAwal = (konfig.nilai || '').trim() || (konfig.model ? (this.$wire?.[konfig.model] || '') : '');
            this.nilai = nilaiAwal;
            this.draft = nilaiAwal;

            const kalenderEl = this.$refs.kalender;
            this.fp = flatpickr(kalenderEl, {
                locale: Object.assign({}, bahasa, { rangeSeparator: ' s/d ' }),
                disableMobile: true,
                inline: true,
                allowInput: false,
                dateFormat: this.formatSimpanBawaan(),
                mode: konfig.mode === 'rentang' ? 'range' : 'single',
                minDate: konfig.min || undefined,
                maxDate: konfig.max || undefined,
                onChange: (tanggal) => {
                    this.draft = this.formatSimpan(tanggal);
                },
                onReady: () => {
                    this.pasangLegenda();
                },
                onMonthChange: () => this.pasangLegenda(),
                onYearChange: () => this.pasangLegenda(),
                onDayCreate: (dObj, dStr, fp, dayElem) => {
                    this.pasangTandaHari(dayElem);
                },
            });

            this.syncBatas();
            if (this.nilai) {
                this.terima(this.nilai, false);
            }

            this.tema();

            if (konfig.model && this.$wire) {
                this.$wire.$watch(konfig.model, (nilai) => {
                    const baru = nilai || '';
                    if (baru !== this.nilai) {
                        this.nilai = baru;
                        this.draft = baru;
                        this.terima(baru, false);
                    }
                });
            }

            if (konfig.tandaModel && this.$wire) {
                this.$wire.$watch(konfig.tandaModel, (nilaiBaru) => {
                    konfig.tanda = nilaiBaru || {};
                    this.legendaSiap = false;
                    if (this.fp) {
                        this.fp.redraw();
                        this.pasangLegenda();
                    }
                });
            }

            this.$watch(() => this.$store?.ui?.isDark, () => this.tema());
        },

        syncBatas() {
            const min = this.$refs.config?.dataset.min || konfig.min || '';
            const max = this.$refs.config?.dataset.max || konfig.max || '';
            konfig.min = min;
            konfig.max = max;
            if (this.fp) {
                this.fp.set('minDate', min || undefined);
                this.fp.set('maxDate', max || undefined);
            }
        },

        buka() {
            this.syncBatas();
            this.draft = this.nilai || '';
            this.terima(this.draft, false);
            this.terbuka = true;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => this.$refs.tombolTutup?.focus());
        },

        tutup() {
            this.terbuka = false;
            this.draft = this.nilai || '';
            this.terima(this.nilai, false);
            document.body.style.overflow = '';
            this.$nextTick(() => this.$refs.trigger?.focus());
        },

        bisaPilih() {
            if (konfig.mode !== 'rentang') return true;
            if (! this.draft) return true;
            return this.draft.includes(' s/d ');
        },

        pilih() {
            if (! this.bisaPilih()) return;
            this.nilai = this.draft || '';
            if (konfig.model && this.$wire) {
                this.$wire.$set(konfig.model, this.nilai, !! konfig.live);
            }
            this.terbuka = false;
            document.body.style.overflow = '';
            this.$nextTick(() => this.$refs.trigger?.focus());
        },

        hapus() {
            this.draft = '';
            if (this.fp) this.fp.clear(false);
        },

        hariIni() {
            if (! this.fp) return;
            const now = new Date();
            const hariIni = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            const parse = (v) => { if (!v) return null; const [y,m,d] = String(v).split('-').map(Number); return y ? new Date(y, m - 1, d) : null; };
            const min = parse(konfig.min);
            const max = parse(konfig.max);
            if ((min && hariIni < min) || (max && hariIni > max)) return;
            this.fp.setDate(hariIni, true);
        },

        labelTampil() {
            if (! this.nilai) return konfig.placeholder || 'Pilih tanggal';
            if (konfig.mode === 'rentang') {
                const [a, b] = String(this.nilai).split(' s/d ');
                if (! a || ! b) return konfig.placeholder || 'Pilih rentang';
                return this.formatManusia(a) + ' s/d ' + this.formatManusia(b);
            }
            if (konfig.mode === 'bulan') {
                const [y, m] = String(this.nilai).split('-');
                const d = new Date(Number(y), Number(m) - 1, 1);
                return d.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            }
            return this.formatManusia(this.nilai);
        },

        formatManusia(ymd) {
            const [y, m, d] = String(ymd).split('-').map(Number);
            if (! y || ! m || ! d) return ymd;
            return new Date(y, m - 1, d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        },

        formatSimpanBawaan() {
            return konfig.mode === 'bulan' ? 'Y-m' : 'Y-m-d';
        },

        formatSimpan(tanggal) {
            if (! tanggal || tanggal.length === 0) return '';
            if (konfig.mode === 'rentang') {
                if (tanggal.length < 2) return this.flatpickr.formatDate(tanggal[0], 'Y-m-d');
                return tanggal.slice(0, 2).map((d) => this.flatpickr.formatDate(d, 'Y-m-d')).join(' s/d ');
            }
            if (konfig.mode === 'bulan') return this.flatpickr.formatDate(tanggal[0], 'Y-m');
            return this.flatpickr.formatDate(tanggal[0], 'Y-m-d');
        },

        terima(nilai, triggerChange = false) {
            if (! this.fp) return;
            if (! nilai) {
                this.fp.clear(triggerChange);
                return;
            }
            if (konfig.mode === 'rentang') {
                const bagian = String(nilai).split(' s/d ');
                this.fp.setDate(bagian.length === 2 ? bagian : [bagian[0]], triggerChange, 'Y-m-d');
                return;
            }
            this.fp.setDate(nilai, triggerChange, this.formatSimpanBawaan());
        },

        pasangTandaHari(dayElem) {
            if (! konfig.tanda || ! dayElem?.dateObj || ! this.flatpickr) return;
            const ymd = this.flatpickr.formatDate(dayElem.dateObj, 'Y-m-d');
            const info = konfig.tanda[ymd];
            if (! info) return;
            const adaAbsen = Boolean((typeof info.absen === 'number' && info.absen > 0) || info.absen === true || info === 'absen' || (Array.isArray(info) && info.includes('absen')));
            const adaIzin = Boolean((typeof info.izin === 'number' && info.izin > 0) || info.izin === true || info === 'izin' || (Array.isArray(info) && info.includes('izin')));
            if (! adaAbsen && ! adaIzin) return;
            dayElem.classList.add('has-tanda');
            const wrap = document.createElement('span');
            wrap.className = 'flatpickr-day-dots';
            if (adaAbsen) { const dot = document.createElement('span'); dot.className = 'flatpickr-day-dot dot-absen'; wrap.appendChild(dot); }
            if (adaIzin) { const dot = document.createElement('span'); dot.className = 'flatpickr-day-dot dot-izin'; wrap.appendChild(dot); }
            dayElem.appendChild(wrap);
        },

        pasangLegenda() {
            if (! konfig.tanda || this.legendaSiap || ! this.fp?.calendarContainer) return;
            this.legendaSiap = true;
            const baris = document.createElement('div');
            baris.className = 'flatpickr-legenda-baris';
            baris.innerHTML = '<span class="flatpickr-legenda-item"><span class="flatpickr-day-dot dot-absen"></span> Hadir / Absen</span><span class="flatpickr-legenda-item"><span class="flatpickr-day-dot dot-izin"></span> Izin / Cuti</span>';
            this.fp.calendarContainer.appendChild(baris);
        },

        tema() {
            if (this.fp?.calendarContainer) {
                this.fp.calendarContainer.classList.toggle('dark', !! this.$store?.ui?.isDark);
            }
        },
    }));
});
