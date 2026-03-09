<!DOCTYPE html>
<html>
<head>
<title>Sistema de Tutorías</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#ffe6f2;
font-family:Arial;
}

.header{
background:#ff66b3;
color:white;
padding:20px;
text-align:center;
font-size:26px;
font-weight:bold;
}

.card{
margin-top:40px;
border-radius:20px;
box-shadow:0px 8px 20px rgba(0,0,0,0.15);
}

.btn-pink{
background:#ff3399;
color:white;
}

.btn-pink:hover{
background:#ff007f;
color:white;
}

</style>
</head>

<body>

<div class="header">
Sistema de Registro de Tutorías - Angela
</div>

<div class="container">

<div class="card p-4">

<h4 class="mb-4">Solicitar Tutoría</h4>

<form>

<div class="mb-3">
<label>Nombre del estudiante</label>
<input type="text" class="form-control" placeholder="Escribe tu nombre">
</div>

<div class="mb-3">
<label>Materia</label>
<select class="form-control">
<option>Programación</option>
<option>Base de Datos</option>
<option>Matemáticas</option>
<option>Ingeniería de Software</option>
</select>
</div>

<div class="mb-3">
<label>Fecha de tutoría</label>
<input type="date" class="form-control">
</div>

<div class="mb-3">
<label>Hora disponible</label>
<input type="time" class="form-control">
</div>

<div class="mb-3">
<label>Comentario</label>
<textarea class="form-control" rows="3"></textarea>
</div>

<button class="btn btn-pink">Solicitar Tutoría</button>

</form>

</div>

</div>

</body>
</html>