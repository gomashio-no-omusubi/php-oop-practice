<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー管理プログラム</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
            border-bottom: 3px solid #0066cc;
            padding-bottom: 10px;
        }

        h2 {
            color: #0066cc;
            margin-top: 30px;
        }

        .user-info {
            background-color: #f0f8ff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #0066cc;
        }

        .adult {
            color: #28a745;
        }

        .minor {
            color: #dc3545;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>ユーザー管理プログラム</h1>

        <?php

        class User
        {
            public string $name;
            public int $age;

            public function __construct(string $name, int $age)
            {
                $this->name = $name;
                $this->age = $age;
            }

            public function introduce()
            {
                echo "<div class='user-info'>こんにちは、私は{$this->name}です。{$this->age}歳です。</div>";
            }

            public function isAdult()
            {
                return $this->age >= 18;
            }
        }

        $users = [
            new User("田中太郎", 25),
            new User("佐藤花子", 17),
            new User("鈴木一郎", 30)
        ];

        echo "<h2>自己紹介</h2>";
        foreach ($users as $user) {
            $user->introduce();
        }

        echo "<h2>成人判定</h2>";
        foreach ($users as $user) {
            if ($user->isAdult()) {
                echo "<p class='adult'>✓ {$user->name}さんは成人です。</p>";
            } else {
                echo "<p class='minor'>✗ {$user->name}さんは未成年です。</p>";
            }
        }

        ?>

    </div>
</body>

</html>