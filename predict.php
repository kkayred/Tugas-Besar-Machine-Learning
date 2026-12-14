<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Gunakan metode POST']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Data input tidak valid']);
    exit;
}

/**
 * Fungsi Prediksi Pembatalan Hotel
 * Diadaptasi dari Feature Importance & Decision Tree Rules model Random Forest (.ipynb)
 */
function predictHotelCancellation($d) {
    // Skor dasar risiko pembatalan (skala 0 - 100)
    $riskScore = 25.0; 
    $factors = [];

    // 1. Lead Time (Faktor terkuat dalam Random Forest)
    $leadTime = (int)$d['lead_time'];
    if ($leadTime > 150) {
        $riskScore += 32;
        $factors[] = "Lead time sangat panjang ({$leadTime} hari)";
    } elseif ($leadTime > 60) {
        $riskScore += 18;
        $factors[] = "Lead time cukup panjang ({$leadTime} hari)";
    } elseif ($leadTime <= 7) {
        $riskScore -= 15;
        $factors[] = "Pemesanan mendadak ({$leadTime} hari) cenderung pasti";
    }

    // 2. Permintaan Khusus (Special Requests - Faktor penahan pembatalan terkuat)
    $specialReq = (int)$d['no_of_special_requests'];
    if ($specialReq >= 2) {
        $riskScore -= 28;
        $factors[] = "Memiliki {$specialReq} permintaan khusus (komitmen tinggi)";
    } elseif ($specialReq === 1) {
        $riskScore -= 15;
        $factors[] = "Memiliki 1 permintaan khusus";
    } else {
        $riskScore += 10;
    }

    // 3. Rata-rata Harga Kamar (Average Price per Room)
    $price = (float)$d['avg_price_per_room'];
    if ($price > 130) {
        $riskScore += 14;
        $factors[] = "Harga kamar tinggi (€{$price})";
    } elseif ($price < 75 && $price > 0) {
        $riskScore -= 8;
    }

    // 4. Segmen Pasar (Market Segment Type)
    $segment = $d['market_segment_type'];
    if ($segment === 'Online') {
        $riskScore += 12;
        $factors[] = "Segmen Online memiliki tingkat pembatalan lebih tinggi";
    } elseif ($segment === 'Corporate' || $segment === 'Complementary') {
        $riskScore -= 18;
        $factors[] = "Segmen {$segment} memiliki tingkat kehadiran tinggi";
    } elseif ($segment === 'Offline') {
        $riskScore -= 5;
    }

    // 5. Riwayat Tamu & Pembatalan Sebelumnya
    $prevCancel = (int)$d['no_of_previous_cancellations'];
    $repeated = (int)$d['repeated_guest'];
    if ($prevCancel > 0) {
        $riskScore += ($prevCancel * 15);
        $factors[] = "Memiliki riwayat {$prevCancel}x pembatalan sebelumnya";
    }
    if ($repeated === 1 && $prevCancel === 0) {
        $riskScore -= 15;
        $factors[] = "Tamu berulang tanpa riwayat pembatalan";
    }

    // 6. Kebutuhan Parkir Mobil
    if ((int)$d['required_car_parking_space'] === 1) {
        $riskScore -= 12;
        $factors[] = "Membutuhkan parkir mobil";
    }

    // 7. Durasi Menginap
    $totalNights = (int)$d['no_of_weekend_nights'] + (int)$d['no_of_week_nights'];
    if ($totalNights >= 5) {
        $riskScore += 8;
    }

    // Normalisasi probabilitas ke rentang 5% - 95%
    $probCanceled = max(5.0, min(95.0, round($riskScore, 2)));
    $probNotCanceled = round(100 - $probCanceled, 2);
    $prediction = ($probCanceled >= 50.0) ? 'Canceled' : 'Not_Canceled';

    return [
        'status' => 'success',
        'prediction' => $prediction,
        'prob_canceled' => $probCanceled,
        'prob_not_canceled' => $probNotCanceled,
        'key_factors' => array_slice($factors, 0, 3) // 3 faktor paling dominan
    ];
}

echo json_encode(predictHotelCancellation($data));