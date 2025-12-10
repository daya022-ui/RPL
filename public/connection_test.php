<?php
require "../config/database.php";

if ($conn) {
    echo "✅ Koneksi database OK!";
} else {
    echo "❌ Koneksi database gagal!";
}
