Se usó un 71% del almacenamiento … Si te quedas sin espacio, no podrás guardar archivos en Drive, crear copias de seguridad en Google Fotos ni usar Gmail. Obtén 100 GB de almacenamiento por COP 8,900 COP 2,000 al mes durante 2 meses.
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="innav.css">

</head>
<body>
<header>
        <div class="header-content">
            <div class="logo">
                <img src="./bioessence.png" alt="">
            </div>
            <div class="menu" id="show-menu">
                <nav>
                    <ul><li>
                        <div class="search-container">
                            <img src="search.svg" alt="Buscar" class="search-icon">
                            <input type="search" name="" id="" placeholder="Buscar...">
                        </div>
                        </li>
                        <li><a href="login.php">Iniciar Sesion</a></li>
                        <li><a href="sobre_nosotros.html">Sobre Nosotros</a></li>
                        <li class="user-icon" onclick="toggleUser()">
                            <a href="#"><img src="user.svg" alt=""></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div id="icon-menu">
            <img src="./menu.svg" alt="">
        </div>
        
    </form>
    </header>
        
        <div class="container-text">
            <h1>Únete a la revolución sostenible</h1>
            <h2>Transforma tú hogar, transforma el planeta. En Bioessence, ofrecemos productos sostenibles y reciclables para que vivas en armonía con la naturaleza</h2>
            <p>Crea una cuenta para empezar con la compra y contribuir al desarrollo sostenible.</p>
            <a href="./registro.html"><input type="submit" value="¡Regístrate ahora!" ></a>
            <a href="#">Terminos y Condiciones</a>
        </div>
        

    <div class="container-all" id="move-content"> </div>
    <div class="overlay" id="overlay" onclick="toggleCart()"></div>

</body>
<script>
    document.getElementById("icon-menu").addEventListener("click", mostrar_menu);

function mostrar_menu() {
    document.getElementById("move-content").classList.toggle('move-container-all');
    document.getElementById("show-menu").classList.toggle('show-lateral');
}


 
</script>
</html>