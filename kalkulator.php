<?php
class Kalkulator {
    public function hitung($ekspresi) {
        if (!preg_match('#^[0-9+\-*\/. ]+$#', $ekspresi)) {
            return "Error";
        }
        try {
            return eval("return $ekspresi;");
        } catch (Throwable $e) {
            return "Error";
        }
    }
}

$layar = "";
if (isset($_POST['tombol'])) {
    $layar = $_POST['layar'];
    $tombol = $_POST['tombol'];

    if ($tombol === "C") {
        $layar = "";
    } elseif ($tombol === "=") {
        $kalkulator = new Kalkulator();
        $layar = $kalkulator->hitung($layar);
    } else {
        $layar .= $tombol;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Kawaii</title>

<style>
/* ===== BODY BENAR-BENAR TENGAH ===== */
body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #ffd1dc, #dbe9ff);
    font-family: "Comic Sans MS", "Segoe UI", sans-serif;

    display: grid;
    place-items: center;
}

/* ===== KALKULATOR PUTIH (RAPIH) ===== */
.kalkulator {
    width: 320px;
    background: #fff;
    padding: 22px 20px;
    border-radius: 30px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.18);
    position: relative;
    margin: 0 auto;
    height: 520px
}

/* ===== BERUANG ===== */
.bear {
    text-align: center;
    font-size: 60px;
    animation: bounce 2s infinite;
    margin-bottom: -5px;
}

@keyframes bounce {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.kalkulator:hover .bear {
    animation: shake 0.4s;
}

@keyframes shake {
    0% { transform: rotate(0); }
    25% { transform: rotate(5deg); }
    50% { transform: rotate(-5deg); }
    75% { transform: rotate(5deg); }
    100% { transform: rotate(0); }
}

/* ===== JUDUL ===== */
.judul {
    text-align: center;
    font-size: 18px;
    color: #ff7aa2;
    margin-bottom: 12px;
}

/* ===== LAYAR ===== */
.layar {
    width: 100%;
    height: 60px;
    font-size: 24px;
    text-align: right;
    padding: 12px;
    border-radius: 18px;
    border: none;
    background: #f6f8ff;
    margin-bottom: 15px;
    box-shadow: inset 0 3px 6px rgba(0,0,0,0.1);
    box-sizing: border-box;
}

/* ===== GRID TOMBOL ===== */
.grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    justify-items: center;
}

/* ===== TOMBOL ===== */
button {
    width: 58px;
    height: 58px;
    font-size: 18px;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: 0.15s;
    box-shadow: 0 4px #ccc;
}

button:hover {
    transform: scale(1.1);
    filter: brightness(1.05);
}

button:active {
    transform: translateY(3px);
    box-shadow: 0 1px #aaa;
}

.angka {
    background: #ffe6f0;
    color: #444;
}

.operator {
    background: #cce6ff;
    color: #333;
    font-weight: bold;
}

.hapus {
    background: #ffb3c6;
    color: #fff;
    font-weight: bold;
}

.hasil {
    background: #b2f2bb;
    color: #333;
    font-weight: bold;
    border-radius: 25px;
    grid-column: span 2;
    width: 100%;
}

/* ===== SPARKLE ===== */
.sparkle {
    position: fixed;
    pointer-events: none;
    animation: sparkle 0.8s linear forwards;
    font-size: 16px;
}

@keyframes sparkle {
    0% {
        transform: scale(0);
        opacity: 1;
    }
    100% {
        transform: scale(1.5) translateY(-25px);
        opacity: 0;
    }
}
</style>
</head>

<body>

<div class="kalkulator">
    <div class="bear">🧸</div>
    <div class="judul">🌸 Kawaii Calc 🌸</div>

    <form method="post">
        <input type="text" class="layar" name="layar" value="<?= $layar ?>" readonly>

        <div class="grid">
            <button class="hapus" name="tombol" value="C">🧹</button>
            <button class="operator" name="tombol" value="/">➗</button>
            <button class="operator" name="tombol" value="*">✖️</button>
            <button class="operator" name="tombol" value="-">➖</button>

            <button class="angka" name="tombol" value="7">7</button>
            <button class="angka" name="tombol" value="8">8</button>
            <button class="angka" name="tombol" value="9">9</button>
            <button class="operator" name="tombol" value="+">➕</button>

            <button class="angka" name="tombol" value="4">4</button>
            <button class="angka" name="tombol" value="5">5</button>
            <button class="angka" name="tombol" value="6">6</button>
            <div></div>

            <button class="angka" name="tombol" value="1">1</button>
            <button class="angka" name="tombol" value="2">2</button>
            <button class="angka" name="tombol" value="3">3</button>
            <div></div>

            <button class="angka" name="tombol" value="0">0</button>
            <button class="angka" name="tombol" value=".">✨</button>
            <button class="hasil" name="tombol" value="=">🎀 =</button>
        </div>
    </form>
</div>

<script>
document.querySelectorAll("button").forEach(btn => {
    btn.addEventListener("click", () => {
        const sparkle = document.createElement("div");
        sparkle.className = "sparkle";

        const icons = ["✨","💖","🌸","⭐","🎀"];
        sparkle.textContent = icons[Math.floor(Math.random() * icons.length)];

        const rect = btn.getBoundingClientRect();
        sparkle.style.left = rect.left + rect.width / 2 + "px";
        sparkle.style.top = rect.top + rect.height / 2 + "px";

        document.body.appendChild(sparkle);
        setTimeout(() => sparkle.remove(), 800);
    });
});
</script>

</body>
</html>
