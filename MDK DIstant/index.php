<?php
// =========================
// ЗАДАНИЕ 1 — Карточки пользователей
// =========================

$users = [
    [
        "name" => "Иван Иванов",
        "age" => 22,
        "email" => "ivan@mail.com",
        "city" => "Москва"
    ],
    [
        "name" => "Анна Смирнова",
        "age" => 19,
        "email" => "anna@mail.com",
        "city" => "Санкт-Петербург"
    ],
    [
        "name" => "Дмитрий Петров",
        "age" => 25,
        "email" => "dmitriy@mail.com",
        "city" => "Казань"
    ],
    [
        "name" => "Елена Кузнецова",
        "age" => 28,
        "email" => "elena@mail.com",
        "city" => "Новосибирск"
    ],
    [
        "name" => "Максим Орлов",
        "age" => 21,
        "email" => "maksim@mail.com",
        "city" => "Екатеринбург"
    ]
];

// =========================
// ЗАДАНИЕ 2 — Мини-калькулятор
// =========================

$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $operation = $_POST["operation"];

    // Проверка на пустые поля
    if ($num1 === "" || $num2 === "") {
        $error = "Заполните все поля!";
    }
    // Проверка на числа
    elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Введите корректные числа!";
    }
    else {

        switch ($operation) {

            case "+":
                $result = $num1 + $num2;
                break;

            case "-":
                $result = $num1 - $num2;
                break;

            case "*":
                $result = $num1 * $num2;
                break;

            case "/":
                if ($num2 == 0) {
                    $error = "Деление на 0 невозможно!";
                } else {
                    $result = $num1 / $num2;
                }
                break;

            case "%":
                if ($num2 == 0) {
                    $error = "Нельзя делить на 0!";
                } else {
                    $result = $num1 % $num2;
                }
                break;

            case "^":
                $result = pow($num1, $num2);
                break;

            default:
                $error = "Неизвестная операция!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP Практика</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background: #f4f6f9;
            padding: 40px;
            color: #333;
        }

        h1{
            text-align: center;
            margin-bottom: 30px;
            color: #222;
        }

        h2{
            margin-bottom: 20px;
            color: #444;
        }

        /* =========================
           Карточки пользователей
        ========================= */

        .users-container{
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-bottom: 60px;
        }

        .user-card{
            background: white;
            width: 260px;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .user-card:hover{
            transform: translateY(-5px);
        }

        .user-card h3{
            font-size: 24px;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .user-card p{
            margin: 8px 0;
            font-size: 16px;
        }

        .user-card a{
            color: #3498db;
            text-decoration: none;
        }

        .user-card a:hover{
            text-decoration: underline;
        }

        /* =========================
           Калькулятор
        ========================= */

        .calculator{
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        form{
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input, select{
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
        }

        button{
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #3498db;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #2980b9;
        }

        .result{
            margin-top: 20px;
            padding: 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 10px;
        }

        .error{
            margin-top: 20px;
            padding: 15px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 10px;
        }

    </style>
</head>
<body>

    <h1>Практика PHP</h1>

    <!-- =========================
         ЗАДАНИЕ 1
    ========================= -->

    <h2>Задание 2: Генератор карточек пользователей</h2>

    <div class="users-container">

        <?php
        foreach($users as $user){

            echo "
                <div class='user-card'>

                    <h3>{$user['name']}, {$user['age']} лет</h3>

                    <p>
                        Email:
                        <a href='mailto:{$user['email']}'>
                            {$user['email']}
                        </a>
                    </p>

                    <p>Город: {$user['city']}</p>

                </div>
            ";
        }
        ?>

    </div>

    <!-- =========================
         ЗАДАНИЕ 2
    ========================= -->

    <div class="calculator">

        <h2>Задание 1: Мини-калькулятор</h2>

        <form method="POST">

            <input type="text" name="num1" placeholder="Введите первое число">

            <input type="text" name="num2" placeholder="Введите второе число">

            <select name="operation">
                <option value="+">Сложение (+)</option>
                <option value="-">Вычитание (-)</option>
                <option value="*">Умножение (*)</option>
                <option value="/">Деление (/)</option>
                <option value="%">Остаток (%)</option>
                <option value="^">Степень (^)</option>
            </select>

            <button type="submit">Вычислить</button>

        </form>

        <?php if($result !== ""): ?>
            <div class="result">
                Результат: <strong><?php echo $result; ?></strong>
            </div>
        <?php endif; ?>

        <?php if($error !== ""): ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>