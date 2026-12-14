<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Pembatalan Pesanan Hotel</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f4f5; color: #18181b; margin: 0; padding: 24px; }
        .container { max-width: 960px; margin: 0 auto; background: #ffffff; border: 1px solid #d4d4d8; padding: 32px; }
        h1 { font-size: 20px; margin: 0 0 24px 0; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #e4e4e7; padding-bottom: 16px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .form-group { display: flex; flex-direction: column; }
        label { font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #3f3f46; }
        input, select { padding: 10px; border: 1px solid #a1a1aa; background: #fafafa; color: #18181b; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #18181b; background: #ffffff; }
        .btn-group { display: flex; gap: 12px; margin-top: 24px; }
        .btn-submit { flex: 3; padding: 14px; background: #18181b; color: #ffffff; border: none; font-size: 14px; font-weight: 600; cursor: pointer; letter-spacing: 0.5px; }
        .btn-submit:hover { background: #3f3f46; }
        .btn-submit:disabled { background: #a1a1aa; cursor: not-allowed; }
        .btn-reset { flex: 1; padding: 14px; background: #ffffff; color: #18181b; border: 1px solid #18181b; font-size: 14px; font-weight: 600; cursor: pointer; letter-spacing: 0.5px; }
        .btn-reset:hover { background: #f4f4f5; }
        .result-box { margin-top: 28px; border: 2px solid #18181b; padding: 20px; background: #fafafa; }
        .result-header { font-size: 12px; text-transform: uppercase; color: #52525b; font-weight: 700; }
        .result-status { font-size: 24px; font-weight: 800; margin: 8px 0; }
        .bar-container { width: 100%; height: 12px; background: #e4e4e7; margin-top: 12px; display: flex; }
        .bar-cancel { background: #18181b; height: 100%; transition: width 0.3s ease; }
        .metrics { display: flex; justify-content: space-between; font-size: 13px; margin-top: 8px; font-weight: 600; }
        .factors { margin-top: 16px; padding-top: 12px; border-top: 1px solid #d4d4d8; font-size: 13px; }
        .factors ul { margin: 6px 0 0 18px; padding: 0; color: #3f3f46; }
        @media (max-width: 768px) { .grid { grid-template-columns: 1fr; } .btn-group { flex-direction: column; } }
    </style>
</head>
<body>
<div id="app" class="container">
    <h1>Sistem Prediksi Pembatalan Pesanan Hotel</h1>

    <form @submit.prevent="submitPrediction">
        <div class="grid">
            <div class="form-group">
                <label>Lead Time (Hari sebelum check-in)</label>
                <input type="number" v-model.number="form.lead_time" min="0" required>
            </div>
            <div class="form-group">
                <label>Rata-rata Harga Kamar (EUR)</label>
                <input type="number" step="0.01" v-model.number="form.avg_price_per_room" min="0" required>
            </div>
            <div class="form-group">
                <label>Jumlah Permintaan Khusus</label>
                <input type="number" v-model.number="form.no_of_special_requests" min="0" required>
            </div>
            <div class="form-group">
                <label>Segmen Pasar</label>
                <select v-model="form.market_segment_type">
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                    <option value="Corporate">Corporate</option>
                    <option value="Complementary">Complementary</option>
                    <option value="Aviation">Aviation</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tipe Kamar Dipesan</label>
                <select v-model="form.room_type_reserved">
                    <option value="Room_Type 1">Room_Type 1</option>
                    <option value="Room_Type 2">Room_Type 2</option>
                    <option value="Room_Type 3">Room_Type 3</option>
                    <option value="Room_Type 4">Room_Type 4</option>
                    <option value="Room_Type 5">Room_Type 5</option>
                    <option value="Room_Type 6">Room_Type 6</option>
                    <option value="Room_Type 7">Room_Type 7</option>
                </select>
            </div>
            <div class="form-group">
                <label>Paket Makan</label>
                <select v-model="form.type_of_meal_plan">
                    <option value="Meal Plan 1">Meal Plan 1</option>
                    <option value="Meal Plan 2">Meal Plan 2</option>
                    <option value="Meal Plan 3">Meal Plan 3</option>
                    <option value="Not Selected">Not Selected</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Dewasa</label>
                <input type="number" v-model.number="form.no_of_adults" min="0" required>
            </div>
            <div class="form-group">
                <label>Jumlah Anak-anak</label>
                <input type="number" v-model.number="form.no_of_children" min="0" required>
            </div>
            <div class="form-group">
                <label>Malam Akhir Pekan (Weekend)</label>
                <input type="number" v-model.number="form.no_of_weekend_nights" min="0" required>
            </div>
            <div class="form-group">
                <label>Malam Hari Kerja (Week Nights)</label>
                <input type="number" v-model.number="form.no_of_week_nights" min="0" required>
            </div>
            <div class="form-group">
                <label>Butuh Parkir Mobil</label>
                <select v-model.number="form.required_car_parking_space">
                    <option :value="0">Tidak (0)</option>
                    <option :value="1">Ya (1)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tamu Berulang (Repeated Guest)</label>
                <select v-model.number="form.repeated_guest">
                    <option :value="0">Tidak (0)</option>
                    <option :value="1">Ya (1)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tahun Kedatangan</label>
                <input type="number" v-model.number="form.arrival_year" min="0" max="2030" required>
            </div>
            <div class="form-group">
                <label>Bulan Kedatangan (1-12)</label>
                <input type="number" v-model.number="form.arrival_month" min="0" max="12" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kedatangan (1-31)</label>
                <input type="number" v-model.number="form.arrival_date" min="0" max="31" required>
            </div>
            <div class="form-group">
                <label>Riwayat Pembatalan Sebelumnya</label>
                <input type="number" v-model.number="form.no_of_previous_cancellations" min="0" required>
            </div>
            <div class="form-group">
                <label>Riwayat Pesanan Tidak Batal</label>
                <input type="number" v-model.number="form.no_of_previous_bookings_not_canceled" min="0" required>
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-submit" :disabled="loading">
                {{ loading ? 'Memproses...' : 'PREDIKSI STATUS RESERVASI' }}
            </button>
            <button type="button" @click="resetForm" class="btn-reset">
                RESET KE 0
            </button>
        </div>
    </form>

    <div v-if="result" class="result-box">
        <div class="result-header">Hasil Analisis Risiko Pembatalan</div>
        <div class="result-status">
            {{ result.prediction === 'Canceled' ? 'BERPOTENSI DIBATALKAN (CANCELED)' : 'TIDAK DIBATALKAN (NOT CANCELED)' }}
        </div>
        <div class="bar-container">
            <div class="bar-cancel" :style="{ width: result.prob_canceled + '%' }"></div>
        </div>
        <div class="metrics">
            <span>Probabilitas Batal: {{ result.prob_canceled }}%</span>
            <span>Probabilitas Tidak Batal: {{ result.prob_not_canceled }}%</span>
        </div>
        <div v-if="result.key_factors && result.key_factors.length" class="factors">
            <strong>Faktor Penentu Utama:</strong>
            <ul>
                <li v-for="(f, idx) in result.key_factors" :key="idx">{{ f }}</li>
            </ul>
        </div>
    </div>

    <div v-if="error" class="result-box" style="border-style: dashed;">
        <strong>Error:</strong> {{ error }}
    </div>
</div>

<script>
const { createApp } = Vue;

const initialForm = () => ({
    no_of_adults: 0,
    no_of_children: 0,
    no_of_weekend_nights: 0,
    no_of_week_nights: 0,
    type_of_meal_plan: 'Meal Plan 1',
    required_car_parking_space: 0,
    room_type_reserved: 'Room_Type 1',
    lead_time: 0,
    arrival_year: 0,
    arrival_month: 0,
    arrival_date: 0,
    market_segment_type: 'Online',
    repeated_guest: 0,
    no_of_previous_cancellations: 0,
    no_of_previous_bookings_not_canceled: 0,
    avg_price_per_room: 0,
    no_of_special_requests: 0
});

createApp({
    data() {
        return {
            loading: false,
            result: null,
            error: null,
            form: initialForm()
        };
    },
    methods: {
        resetForm() {
            this.form = initialForm();
            this.result = null;
            this.error = null;
        },
        async submitPrediction() {
            this.loading = true;
            this.result = null;
            this.error = null;

            try {
                const res = await fetch('predict.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.form)
                });
                const data = await res.json();

                if (data.status === 'success') {
                    this.result = data;
                } else {
                    this.error = data.message || 'Gagal memproses prediksi.';
                }
            } catch (err) {
                this.error = 'Gagal terhubung ke predict.php. Pastikan server PHP aktif.';
            } finally {
                this.loading = false;
            }
        }
    }
}).mount('#app');
</script>
</body>
</html>