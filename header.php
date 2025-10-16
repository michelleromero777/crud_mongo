<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/bootstrap5/bootstrap.min.css">
    <link rel="stylesheet" href="./public/fontawesome-free-6.1.1-web/css/all.css">
    <link rel="stylesheet" href="./public/css/estilo.css">
    <title>Crud mongo con php</title>

    <style>
        /* General */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #FDF6E3; /* fondo cálido tipo crema */
    color: #3E4E50;
    margin: 0;
    padding: 0;
}

/* Contenedor principal */
.container {
    max-width: 900px;
    margin: 40px auto;
    background: #FFFFFF;
    border-radius: 12px;
    padding: 30px 40px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
}

/* Encabezados */
h2 {
    color: #4169E1; /* azul royal suave */
    margin-bottom: 25px;
    font-weight: 700;
}

/* Botones */
.btn {
    border-radius: 8px;
    font-weight: 600;
    padding: 10px 20px;
    cursor: pointer;
    transition: background 0.3s ease;
    border: none;
}

.btn-outline-info {
    background: transparent;
    color: #4169E1;
    border: 2px solid #4169E1;
}

.btn-outline-info:hover {
    background: #4169E1;
    color: #fff;
}

.btn-warning {
    background: #FFB347; /* naranja suave */
    color: #fff;
}

.btn-warning:hover {
    background: #ff9f00;
}

.btn-danger {
    background: #FF6B6B; /* rojo suave */
    color: #fff;
}

.btn-danger:hover {
    background: #ff3b3b;
}

/* Formularios */
label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
    color: #555;
}

input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border: 1.8px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

input[type="text"]:focus {
    border-color: #4169E1;
    outline: none;
}

/* Tabla */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.table th, .table td {
    padding: 12px 15px;
    text-align: left;
}

.table thead {
    background: #FFB347;
    color: #fff;
}

.table tbody tr:nth-child(odd) {
    background: #FFF7E6;
}

.table tbody tr:hover {
    background: #FFE0B2;
}

/* Alertas */
.alert {
    border-radius: 8px;
    padding: 15px;
    font-weight: 600;
}

.alert-danger {
    background-color: #ffdddd;
    border: 1.5px solid #ff6b6b;
    color: #b30000;
}

/* Iconos */
.fa-solid {
    margin-right: 8px;
}

/* Añadir sombra y estilo para tarjetas */
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(66, 133, 244, 0.15);
    padding: 25px;
    background-color: #fff;
}

/* Fondo personalizado para Delete */
.fondoDelete {
    background-color: #ffe6e6 !important;
    border: 2px solid #ff6b6b !important;
}

/* Responsive */
@media (max-width: 600px) {
    .container {
        padding: 20px;
        margin: 20px 10px;
    }

    .btn {
        width: 100%;
        margin-bottom: 12px;
    }
}

    </style>
</head>
<body>