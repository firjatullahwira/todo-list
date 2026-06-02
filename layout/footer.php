<script>
    // Pilih semua baris tabel (kecuali header)
    const rows = document.querySelectorAll('table tr:not(:first-child)');

    rows.forEach(row => {
        row.addEventListener('mouseover', function() {
            // Membuat warna random
            const randomColor = '#' + Math.floor(Math.random()*16777215).toString(16);
            this.style.backgroundColor = randomColor;
            this.style.color = "white"; // Agar tulisan tetap terbaca
            this.style.transition = "0.3s";
        });

        row.addEventListener('mouseout', function() {
            // Mengembalikan ke warna asal saat kursor menjauh
            this.style.backgroundColor = "";
            this.style.color = "";
        });
    });
</script>
</div>
</body>
</html>