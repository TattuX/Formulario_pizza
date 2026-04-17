<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Pizza</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <form action="pedido.php" method="post">
        <div class="formulario">
            <div class="titulo">
                <h1>Pizza flow</h1>
                <h4>Crea tu pedido con los mejores ingredientes.</h2>
            </div>

            <div class="seccion-contacto">
                <h2>Informacion de contacto</h2>
                <div class="fila">
                    <div class="campo1">
                        <label for="nombre">Nombre: </label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Andres Lopez">
                    </div>
                    <div class="campo2">
                        <label for="telefono">Telefono: </label>
                        <input type="tel" id="telefono" pattern="[0-9]{10}" name="telefono" required placeholder="3128928677">
                    </div>
                </div>

                <div class="fila">
                    <div class="campo3">
                        <label for="direccion">Direccion: </label>
                        <input type="text" id="direccion" name="direccion" required placeholder="Cll 138 # 129-35">
                    </div>
                    <div class="campo4">
                        <label for="email">Email: </label>
                        <input type="email" id="email" name="email" required placeholder="example@example.com">
                    </div>
                </div>
            </div>

            <div class="seccion-pizzas">
                <h2>Selecciona tu pizza</h2>
                <div class="sabores">
                    <div class="tarjeta_pizza">
                        <input type="checkbox" name="pizzas[]" value="PolloChampinones">
                        <img src="pizza_napolitana.jpg" alt="">
                        <h3>Pollo con champiñones</h3>
                        <span>$22.400</span>
                        <input type="number" class="cantidad oculto" name="cantidad_pollochampinones" min="1" max="10">
                    </div>

                    <div class="tarjeta_pizza">
                        <input type="checkbox" name="pizzas[]" value="Napolitana">
                        <img src="pollo_champinones.jpg" alt="">
                        <h3>Napolitana</h3>
                        <span>$24.400</span>
                        <input type="number" class="cantidad oculto" name="cantidad_napolitana" min="1" max="10">
                    </div>

                    <div class="tarjeta_pizza">
                        <input type="checkbox" name="pizzas[]" value="Hawaiana">
                        <img src="pizza_napolitana.jpg" alt="">
                        <h3>Hawaiana</h3>
                        <span>$26.400</span>
                        <input type="number" class="cantidad oculto" name="cantidad_hawaiana" min="1" max="10">
                    </div>
                </div>
            </div>

            <div class="seccion-extras">
                <h2>Personaliza tu pizza</h2>
                <div class="opciones">
                    <div class="opcion">
                        <input type="checkbox" name="extras[]" value="borde_queso">
                        <p>Borde de queso</p>
                        <span>+$2500</span>
                    </div>
                    <div class="opcion">
                        <input type="checkbox" name="extras[]" value="doble_pepperoni">
                        <p>Doble Pepperoni</p>
                        <span>+$3500</span>
                    </div>
                    <div class="opcion">
                        <input type="checkbox" name="extras[]" value="salsa_de_ajo">
                        <p>Salsa de ajo</p>
                        <span>+$2500</span>
                    </div>
                    <div class="opcion">
                        <input type="checkbox" name="extras[]" value="champinones">
                        <p>Champiñones</p>
                        <span>+$2500</span>
                    </div>
                </div>
            </div>

            <div class="seccion-boton">
                <input type="submit" value="Enviar pedido">
            </div>

        </div>

        </div>

        </div>
    </form>





</body>

</html>