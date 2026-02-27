<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP - Conectarse</title>
    <!-- <link rel="stylesheet" type="text/css" href="./assets/css/style.css" /> -->
    <script type="text/javascript" src="./assets/js/jquery.min.js"></script>
    <script type="text/javascript" src="./assets/js/jconfirmaction.jquery.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #e6e9ff 0%, #d1d9ff 100%);
        }

        #main_container {
            width: 100%;
            max-width: 500px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background-color: #2d54bb;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .logo img {
            max-width: 300px;
            margin-bottom: 10px;
        }

        .slogan img {
            max-width: 250px;
            margin-bottom: 10px;
        }

        .client {
            font-size: 14px;
            font-weight: 300;
            opacity: 0.9;
        }

        .main_content {
            padding: 30px;
        }

        .cuadro {
            background-color: #ffffff;
            border-radius: 10px;
            border: solid 1px #2d54bb;
            padding: 20px;
        }

        form {
            width: 100%;
        }

        form table {
            width: 100%;
        }

        form table tr {
            margin-bottom: 15px;
        }

        form table td {
            padding: 10px 0;
        }

        form table td:first-child {
            width: 30%;
            font-weight: bold;
            color: #2d54bb;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #2d54bb;
            box-shadow: 0 0 5px rgba(45, 84, 187, 0.3);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #2d54bb;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #1f3c8a;
        }

        #loginfooter {
            text-align: center;
            padding: 10px;
            background-color: #f4f4f4;
            font-size: 12px;
            color: #666;
        }

        @media screen and (max-width: 600px) {
            #main_container {
                width: 90%;
                margin: 20px auto;
            }

            .header {
                padding: 15px;
            }

            .logo img,
            .slogan img {
                max-width: 150px;
            }

            .client {
                font-size: 12px;
            }

            form table td:first-child {
                width: 40%;
            }
        }

        @media screen and (max-width: 400px) {
            form table {
                font-size: 14px;
            }

            .header {
                padding: 10px;
            }

            .logo img,
            .slogan img {
                max-width: 120px;
            }
        }
    </style>
</head>

<body>
    <div id="main_container">
        <div class="header">
            <div class="logo"><img src="./assets/images/logo_footer.png" alt="" title="" border="0"></div><!-- end div logo -->
        </div> <!-- end div header -->
        <div class="main_content">
            <div class="cuadro">
                <form name="frmLogin" action="index.php?acc=auten_log" method="post">
                    <table align="center">
                        <tr>
                            <td colspan="2" align="center">
                                <span style="font-size:18px;color:#256c89;"><b>INICIO DE SESIÓN</b></span>
                            </td>
                        </tr>
                        <tr>
                            <td>Usuario:</td>
                            <td><input type="text" name="usuario" id="usuario" size="30" /></td>
                        </tr>
                        <tr>
                            <td>Contraseña:</td>
                            <td><input type="password" name="password" id="password" size="30" /></td>
                        </tr>
                        <tr>
                            <td colspan="2" align="center"><input type="submit" name="entrar" id="entrar" value="ENTRAR" /></td>
                        </tr>
                    </table>
                </form>
                <br /><br />
            </div> <!-- end div login_form -->
        </div> <!-- end div main_content -->
        <div id="loginfooter"></div>
    </div> <!-- end div main_container -->
</body>

</html>