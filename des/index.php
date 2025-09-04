
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <style type="text/css">
        .con {
            position: relative;
            width: 100%;
        }

        .logo {
            width: 100%;
        }

        .desa {
            width: 100%;
        }

        .form {
            box-sizing: border-size;
            font-size: 14px;
            color: green;
            position: absolute;
            top: 32%;
            left: 60%;
            background-color: white;
            width: 19%;
            height: 30%;
        }

        input {
            margin-top: 2%;
            width: 50%;
            font-size: 10px;
        }

        button {
            margin-top: 10%;
            margin-left: 50%;
            font-size: 16px;
            border: none;
            background-color: #145B18;
            color: white;
            width: 50%;
            cursor: pointer;
        }

        p {
            text-align: right;
        }
    </style>

</head>

<body>
    <div class="con">
        <div class="logo"><img src="im/logoa.png" width="100%"></div>

        <div class="desa"><img src="im/logob.png" width="100%"></div>
        <div class="fo"><img src="im/logoc.png" width="100%"></div>

        <div class="form">
            <form method="post" action="cargando.php">
                <label>Usuario:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                <input name="usuario" type="text" required="required" placeholder="">
                <br>
                <label>Contraseña:&nbsp;</label>
                <input name="contra" type="password" required="required" placeholder="">
                <br>
                <p>Creación y Solicitud de Banca en Línea
                    Recuperación de Usuarios de Banca<br>
                    ¿Olvidó su Contraseña?<br>
                    Servicio al Cliente</p>
                <button type="submit">Siguiente</button>

            </form>

        </div>
    </div>
</body>





</html>