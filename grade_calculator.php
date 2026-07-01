<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>成績判定システム</h1>
    <h2>【個別成績】</h2>
    <?php
        //配列定義
        $students = [
            ["name" => "田中太郎", "score" => 85],
            ["name" => "佐藤花子", "score" => 92],
            ["name" => "鈴木一郎", "score" => 78],
            ["name" => "高橋美咲", "score" => 65],
            ["name" => "伊藤健太", "score" => 58],
        ];

        //評価を表示
        foreach ($students as $student) {
            echo $student['name'] . ': ' . $student['score'] . ' - 評価' . getGrade($student['score']) . '<br>';
        }

        //成績を評価する関数
        function getGrade(int $score): string
        {
            if($score >= 90) {
                return 'A';
            } elseif ($score >= 80 && $score < 90) {
                return 'B';
            } elseif ($score >= 70 && $score < 80) {
                return 'C';
            } elseif ($score >= 60 && $score < 70) {
                return 'D';
            } else {
                return 'F';
            }
        }
    ?>
    <h2>【統計情報】</h2>
    <?php
        function countPassed(array $students): int
        {
            $passed = 0;
            foreach ($students as $student) {
                if ($student['score'] >= 60) {
                    $passed++;
                }
            }
            return $passed;
        }

        function countFailed (array $students): int
        {
            $failed = 0;
            foreach($students as $student) {
                if ($student['score'] < 60) {
                    $failed++;
                }
            }
            return $failed;
        }

        function averageScore(array $students): float
        {
            $number = 0;
            $total = 0;
            //$average = 0;
            foreach($students as $student){
                $number++;
                $total = $total + $student['score'];
            }
            //$average = $total / $number;
            return $total / $number;
        }

        echo '合格者数: ' . countPassed($students) . '人<br>';
        echo '不合格者数: ' . countFailed($students) . '人<br>';
        echo '平均点: ' . averageScore($students) . '点' ;
    ?>
</body>
</html>