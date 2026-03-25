<?php 
    session_start(); 
    $fields = ['MONITOR', 'KEYBOARD', 'CPU', 'RAM', 'GPU', 'monitor-cost','keyboard-cost','cpu-cost', 'ram-cost', 'gpu-cost', 'TOTAL'];
    foreach ($fields as $field) {
        if (!isset($_SESSION[$field])) {
            $_SESSION[$field] = (strpos($field, 'cost') !== false || $field == 'TOTAL') ? 0 : 'n/a';
        }
    }

    if(isset($_POST['submit'])) {
        $_SESSION['MONITOR'] = $_POST['MONITOR'];
        $_SESSION['KEYBOARD'] = $_POST['KEYBOARD'];
        $_SESSION['CPU'] = $_POST['CPU'];
        $_SESSION['RAM'] = $_POST['RAM'];
        $_SESSION['GPU'] = $_POST['GPU'];

        monitor();
        keyboard();
        cpu();
        ram();
        gpu();
        TOTAL();
    }

    function monitor() : void {
        $selectedMonitor = strtoupper($_SESSION['MONITOR']);
        switch ($selectedMonitor) {
            case 'ASUS': 
                $_SESSION['monitor-cost'] = 145; 
            break;
            case 'ACER': 
                $_SESSION['monitor-cost'] = 165; 
            break;
            case 'HP': 
                $_SESSION['monitor-cost'] = 110;
            break;
            case 'DELL': 
                $_SESSION['monitor-cost'] = 130;
            break;
            case 'SAMSUNG': 
                $_SESSION['monitor-cost'] = 150; 
            break;
            default: $_SESSION['monitor-cost'] = 0; break;
        }
    }

    function keyboard(): void {
        $selectedKeyboard = strtoupper($_SESSION['KEYBOARD']);
        switch ($selectedKeyboard) {
            case 'LOGITECH': 
                $_SESSION['keyboard-cost'] = 55; 
            break;
            case 'RAKK':
                $_SESSION['keyboard-cost'] = 65; 
            break;
            case 'RAZER': 
                $_SESSION['keyboard-cost'] = 65;
            break;
            case 'RED DRAGON': 
                $_SESSION['keyboard-cost'] = 50;
            break;
            case 'A4TECH': 
                $_SESSION['keyboard-cost'] = 75; 
            break;
            default: $_SESSION['keyboard-cost'] = 0; break;
        }
    }

    function cpu(): void {
        $selectedCPU = strtoupper($_SESSION['CPU']);
        switch ($selectedCPU) {
            case 'INTEL I3': 
                $_SESSION['cpu-cost'] = 65; 
            break;
            case 'INTEL I5': 
                $_SESSION['cpu-cost'] = 60; 
            break;
            case 'INTEL I7': 
                $_SESSION['cpu-cost'] = 70;
            break;
            case 'AMD RYZEN 5': 
                $_SESSION['cpu-cost'] = 60;
            break;
            case 'AMD RYZEN 7': 
                $_SESSION['cpu-cost'] = 55;
            break;
            default: $_SESSION['cpu-cost'] = 0; break;
        }
    }

    function ram(): void {
        $selectedRAM = strtoupper($_SESSION['RAM']);
        switch ($selectedRAM) {
            case '4GB DDR5': 
                $_SESSION['ram-cost'] = 165; 
            break;
            case '8GB DDR5': 
                $_SESSION['ram-cost'] = 155; 
            break;
            case '16GB DDR5': 
                $_SESSION['ram-cost'] = 140;
            break;
            case '32GB DDR5': 
                $_SESSION['ram-cost'] = 199; 
            break;
            case '64GB DDR5': 
                $_SESSION['ram-cost'] = 22; 
            break;
            default: $_SESSION['ram-cost'] = 0; break;
        }
    }

    function gpu(): void {
        $selectedGPU = strtoupper($_SESSION['GPU']);
        switch ($selectedGPU) {
            case 'RADEON RX580': 
                $_SESSION['gpu-cost'] = 125; 
            break;
            case 'NVIDIA 1650': 
                $_SESSION['gpu-cost'] = 80; 
            break;
            case 'NVIDIA 3050': 
                $_SESSION['gpu-cost'] = 90; 
            break;
            case 'NVIDIA 4080': 
                $_SESSION['gpu-cost'] = 199;
            break;
            case 'NVIDIA 5060': 
                $_SESSION['gpu-cost'] = 110; 
            break;
            default: $_SESSION['gpu-cost'] = 0; break;
        }
    }

    function TOTAL(): void {
        $_SESSION['TOTAL'] = $_SESSION['monitor-cost'] + $_SESSION['keyboard-cost'] + $_SESSION['cpu-cost'] + $_SESSION['ram-cost'] + $_SESSION['gpu-cost'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Easy PC </title>
</head>
<body>
    <center>
        <div style="background-color:greenyellow; margin: 20px; padding: 10px; width: 80%;">
            <h1>EASY PC</h1>
            <form method="post">
                <table border="2px" style="background-color: white; width: 100%;">
                    <thead>
                        <tr>
                            <th>MONITOR</th>
                            <th>KEYBOARD</th>
                            <th>CPU</th>
                            <th>RAM</th>
                            <th>GPU</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $MONITORS = ['ASUS', 'ACER', 'HP', 'DELL', 'SAMSUNG'];
                            $KEYBOARDS = ['Logitech', 'Rakk', 'Razer', 'Red Dragon', 'A4tech'];
                            $CPUS = ['Intel i3', 'Intel i5', 'Intel i7', 'AMD Ryzen 5', 'AMD Ryzen 7'];
                            $RAMS = ['4GB DDR5', '8GB DDR5', '16GB DDR5', '32GB DDR5', '64GB DDR5'];
                            $GPUS = ['Radeon Rx580', 'Nvidia 1650', 'Nvidia 3050', 'Nvidia 4080', 'Nvidia 5060'];

                            for($i=0; $i<5; $i++){
                                echo '<tr>';
                                echo '<td><input type="radio" name="MONITOR" value="'.$MONITORS[$i].'"> '.$MONITORS[$i].'</td>';
                                echo '<td><input type="radio" name="KEYBOARD" value="'.$KEYBOARDS[$i].'"> '.$KEYBOARDS[$i].'</td>';
                                echo '<td><input type="radio" name="CPU" value="'.$CPUS[$i].'"> '.$CPUS[$i].'</td>';
                                echo '<td><input type="radio" name="RAM" value="'.$RAMS[$i].'"> '.$RAMS[$i].'</td>';
                                echo '<td><input type="radio" name="GPU" value="'.$GPUS[$i].'"> '.$GPUS[$i].'</td>';
                                echo '</tr>';
                            }
                        ?>
                    </tbody>
                </table>
                <br>
                <input type="submit" name="submit" value="SUBMIT">
            </form>
            
            <hr>
            <h3>Order Receipt:</h3>
            <p>Monitor: <b><?= $_SESSION['MONITOR'] ?></b> - ₱<?= $_SESSION['monitor-cost'] ?></p>
            <p>Keyboard: <b><?= $_SESSION['KEYBOARD'] ?></b> - ₱<?= $_SESSION['keyboard-cost'] ?></p>
            <p>CPU: <b><?= $_SESSION['CPU'] ?></b> - ₱<?= $_SESSION['cpu-cost'] ?></p>
            <p>RAM: <b><?= $_SESSION['RAM'] ?></b> - ₱<?= $_SESSION['ram-cost'] ?></p>
            <p>GPU: <b><?= $_SESSION['GPU'] ?></b> - ₱<?= $_SESSION['gpu-cost'] ?></p>
            <hr>
            <h2>TOTAL AMOUNT: ₱<?= $_SESSION['TOTAL'] ?></h2>
        </div>
    </center>
</body>
</html>