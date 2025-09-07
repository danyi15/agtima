<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Agro Tiram Madani</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- FAVICON - Multiple formats untuk kompatibilitas maksimal -->
    <link rel="icon" type="image/png" sizes="32x32" href="img/logo-agtima.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/logo-agtima.png">
    <link rel="shortcut icon" href="img/logo-agtima.png">
    <link rel="apple-touch-icon" sizes="180x180" href="img/logo-agtima.png">
    
    <!-- Optional: Untuk Windows tiles -->
    <meta name="msapplication-TileImage" content="img/logo-agtima.png">
    <meta name="msapplication-TileColor" content="#123a08">
    
    <!-- Optional: Untuk theme color -->
    <meta name="theme-color" content="#123a08">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

<!-- Script untuk force refresh favicon jika diperlukan -->
<script>
// Force favicon refresh (jalankan sekali jika favicon tidak berubah)
function refreshFavicon() {
    const favicon = document.querySelector('link[rel="icon"]');
    if (favicon) {
        const newFavicon = favicon.cloneNode(true);
        newFavicon.href = favicon.href + '?v=' + Date.now();
        document.head.removeChild(favicon);
        document.head.appendChild(newFavicon);
        console.log('Favicon refreshed');
    }
}

// Uncomment baris dibawah jika favicon tidak berubah setelah upload
// refreshFavicon();
</script>