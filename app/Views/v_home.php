<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title?></title>
</head>
<body>
    <header>
        <h1>Toko Online Rita</h1>
        <p>“Selamat datang di toko online kami, tempat terbaik untuk menemukan produk berkualitas dengan harga terjangkau.”</p>

        <nav>
            <a href="/produk">
                produk
            </a><br>
            <a href="/keranjang">Keranjang</a>
        </nav>
    </header>
    <content>
        <?php echo session('isLoggedIn')==true?session('nama'). "<br>":"";?>
        <?php echo $content?>
    <content>
    
</body>
</html>