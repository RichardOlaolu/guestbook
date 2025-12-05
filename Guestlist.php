<?php

/**
 * Check if an input name exists in the names.json file
 * Returns an array with status and message
 */
function checkNameAndGetMessage($inputName)
{
    $jsonFile = __DIR__ . '/names.json';

    if (!file_exists($jsonFile)) {
        return ['status' => 'error', 'message' => 'Guest list file not found.'];
    }

    $jsonContent = file_get_contents($jsonFile);
    $data = json_decode($jsonContent, true);

    if (!isset($data['names']) || !is_array($data['names'])) {
        return ['status' => 'error', 'message' => 'Invalid guest list format.'];
    }

    $normalizedInput = strtolower(trim($inputName));

    if (empty($normalizedInput)) {
        return ['status' => 'empty', 'message' => 'Please enter a name to check.'];
    }

    foreach ($data['names'] as $guestName) {
        $normalizedGuest = strtolower(trim($guestName));
        if ($normalizedGuest === $normalizedInput) {
            return [
                'status' => 'found',
                'message' => ' Welcome, ' . htmlspecialchars(trim($inputName)) . '  you\'re on the list!'
            ];
        }
    }

    return [
        'status' => 'not_found',
        'message' => ' Sorry, ' . htmlspecialchars(trim($inputName)) . '  not on the list.'
    ];
}

$name = "";
$nameErr = "";
$message = "";
$resultStatus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $inputName = $_POST["name"];
        $result = checkNameAndGetMessage($inputName);
        $message = $result['message'];
        $resultStatus = $result['status'];
        $name = htmlspecialchars(trim($inputName));
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Guestbook</title>
    <style>
        :root {
            --bg: #f7fbff;
            --card: #fff;
            --muted: #666;
            --ok: #0a8;
            --no: #d00
        }

        html,
        body {
            height: 100%;
            margin: 0;
            font-family: Segoe UI, Roboto, sans-serif;
            background: linear-gradient(180deg, #eaf6ff 0%, var(--bg) 100%)
        }

        .wrap {
            min-height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px
        }

        .card {
            width: 100%;
            max-width: 720px;
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(20, 40, 80, .08);
            padding: 28px
        }

        h1 {
            margin: 0 0 8px;
            font-size: 20px
        }

        p {
            margin: 8px 0;
            color: var(--muted)
        }

        input {
            flex: 1;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d6e6f6;
            font-size: 15px
        }

        button {
            padding: 10px 14px;
            border-radius: 8px;
            border: 0;
            background: #0366d6;
            color: white;
            cursor: pointer;
            font-weight: 600
        }

        .controls {
            display: flex;
            gap: 10px;
            flex-wrap: wrap
        }

        .msg {
            margin-top: 16px;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600
        }

        .found {
            background: rgba(0, 170, 85, .08);
            color: var(--ok);
            border: 1px solid rgba(0, 170, 85, .12)
        }

        .not_found {
            background: rgba(221, 34, 46, .06);
            color: var(--no);
            border: 1px solid rgba(221, 34, 46, .08)
        }

        .error {
            background: rgba(255, 180, 0, .06);
            color: #b36a00;
            border: 1px solid rgba(255, 180, 0, .08)
        }
    </style>
</head>

<body>
    <div class="wrap">
        <main class="card">
            <h1>Guestbook Name Checker</h1>
            <p>Type your name and we will tell you if you are on the list.</p>
            <form method="POST">
                <input name="name" type="text" placeholder="e.g. Alice Johnson" required />
                <div class="controls" style="margin-top: 8px;">
                    <button type="submit">Check Name</button>
                    <a href="index.html" style="padding: 10px 14px; background: #f0f4fb; color: #08306a; text-decoration: none; border-radius: 8px; display: inline-block;">Back</a>
                </div>
            </form>
            <?php if (!empty($nameErr)): ?>
                <div class="msg error"><?php echo $nameErr; ?></div>
            <?php elseif (!empty($message)): ?>
                <div class="msg <?php echo $resultStatus; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
        </main>
    </div>
</body>

</html>