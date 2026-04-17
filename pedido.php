<html>

<head>
    <title>Pedido</title>
</head>

<body>
    <?php
    interface Usuario
    {

        public function traer();
    }

    interface resultado
    {

        public function imprimirResultado();
    }

    class obtener implements Usuario
    {

        protected  $nombre;
        protected  $telefono;
        protected $direccion;
        protected $email;

        public function __construct()
        {
            $this->nombre = $_POST['nombre'];
            $this->telefono = $_POST['telefono'];
            $this->direccion = $_POST['direccion'];
            $this->email = $_POST['email'];
        }

        public function traer()
        {
            echo "Nombre: " . $this->nombre . "<br>";
            echo "Telefono: " . $this->telefono . "<br>";
            echo "Direccion: " . $this->direccion . "<br>";
            echo "Email: " . $this->email . "<br>";
        }
    }

    class Pedido implements resultado
    {

        private $pizzas;
        private $precios;

        public function __construct()
        {
            $this->pizzas = $_POST['pizzas'] ?? [];

            $this->precios = [
                "PolloChampinones" => 22400,
                "Napolitana" => 24400,
                "Hawaiana" => 26400
            ];
        }

        public function imprimirresultado()
        {

            $subtotal = 0;
            $cantidad = 0;

            echo "<h3>Detalles del pedido</h3>";

            foreach ($this->pizzas as $pizza) {
                $precio = $this->precios[$pizza];

                if ($pizza == "PolloChampinones") {
                    $cantidad = $_POST['cantidad_pollochampinones'];
                } elseif ($pizza == "Napolitana") {
                    $cantidad = $_POST['cantidad_napolitana'];
                } elseif ($pizza == "Hawaiana") {
                    $cantidad = $_POST['cantidad_hawaiana'];
                }

                if ($cantidad <= 0) {
                    continue;
                }

                echo "<br> $pizza x $cantidad = $" . ($precio * $cantidad);

                $subtotal += $precio * $cantidad;
            }

            $iva = $subtotal * 0.19;
            $total = $subtotal + $iva;


            echo "<br>Subtotal $" . $subtotal;
            echo "<br> IVA $" . $iva;
            echo "<br> Total $" . $total;
        }
    }


    $usuario = new obtener();
    $usuario->traer();

    $pedido = new Pedido();
    $pedido->imprimirresultado();

    ?>


</body>

</html>