
<?php
$result = "";
$mode = "";

function getWords($text) {
    return preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
}

// BOOK CIPHER ENCRYPTION
function encryptBook($message, $book) {
    $words = getWords($book);
    $msg = getWords($message);
    $result = [];

    foreach ($msg as $word) {
        $position = array_search($word, $words);

        if ($position === false) {
            return "Word not found in book!";
        }

        $result[] = $position + 1;
    }

    return implode(" ", $result);
}

// BOOK CIPHER DECRYPTION
function decryptBook($positions, $book) {
    $words = getWords($book);
    $nums = getWords($positions);
    $result = [];

    foreach ($nums as $num) {
        if (!ctype_digit($num) || (int)$num < 1 ||
            (int)$num > count($words)) {
            return "Invalid position!";
        }

        $result[] = $words[(int)$num - 1];
    }

    return implode(" ", $result);
}

// RUNNING KEY CIPHER
function runningKey($text, $key, $decrypt = false) {
    $letters = preg_match_all('/[A-Za-z]/', $text);

    if ($letters == 0 ||
        preg_match('/[^A-Za-z]/', $key) ||
        strlen($key) < $letters) {
        return "Invalid key! Use enough letters only.";
    }

    $result = "";
    $j = 0;

    for ($i = 0; $i < strlen($text); $i++) {
        $ch = strtoupper($text[$i]);

        if ($ch >= 'A' && $ch <= 'Z') {
            $p = ord($ch) - 65;
            $k = ord(strtoupper($key[$j])) - 65;

            if ($decrypt) {
                $value = ($p - $k + 26) % 26;
            } else {
                $value = ($p + $k) % 26;
            }

            $result .= chr($value + 65);
            $j++;
        } else {
            $result .= $text[$i];
        }
    }

    return $result;
}

// FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mode = $_POST["mode"] ?? "";
    $action = $_POST["action"] ?? "";
    $message = trim($_POST["message"] ?? "");
    $book = trim($_POST["book"] ?? "");
    $key = trim($_POST["key"] ?? "");

    if ($mode == "book") {
        if ($book == "" || $message == "") {
            $result = "Please fill in all fields!";
        } elseif ($action == "encrypt") {
            $result = encryptBook($message, $book);
        } else {
            $result = decryptBook($message, $book);
        }
    }

    elseif ($mode == "running") {
        if ($message == "" || $key == "") {
            $result = "Please fill in all fields!";
        } elseif ($action == "encrypt") {
            $result = runningKey($message, $key, false);
        } else {
            $result = runningKey($message, $key, true);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book & Running Key Cipher</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>BOOK & RUNNING KEY CIPHER</h1>
    <p>Information Security Project</p>

    <h3>Submitted By</h3>
    <p>Hina Arshad — 25011598-151</p>
    <p>Tahira — 25011598-099</p>
    <p>Maryam — 25011598-132</p>
    <p>Alina — 25011598-146</p>

    <h3>Submitted To</h3>
    <p>Madam Aneeza</p>
</header>

<main>

    <section class="card">
        <h2>Project Documentation</h2>
        <p>Read the complete project documentation.</p>

        <a href="Book_and_Running_Key_Cipher_Documentation.docx"
           target="_blank" class="doc-button">
           📘 View Project Documentation
        </a>
    </section>

    <section class="card">
        <h2>Book Cipher</h2>

        <form method="POST">
            <input type="hidden" name="mode" value="book">

            <label>Reference Book Text</label>
            <textarea name="book"
                placeholder="Enter your reference book text"
                required></textarea>

            <label>Message or Encrypted Positions</label>
            <textarea name="message"
                placeholder="Enter your message"
                required></textarea>

            <div class="buttons">
                <button type="submit" name="action" value="encrypt">
                    Encrypt
                </button>

                <button type="submit" name="action" value="decrypt">
                    Decrypt
                </button>
            </div>

            <?php if ($mode == "book"): ?>
                <div class="result">
                    <h3>Result</h3>
                    <?= htmlspecialchars($result) ?>
                </div>
            <?php endif; ?>
        </form>
    </section>

    <section class="card">
        <h2>Running Key Cipher</h2>

        <form method="POST">
            <input type="hidden" name="mode" value="running">

            <label>Message</label>
            <textarea name="message"
                placeholder="Enter your message"
                required></textarea>

            <label>Running Key</label>
            <input type="text" name="key"
                placeholder="Enter your running key"
                required>

            <div class="buttons">
                <button type="submit" name="action" value="encrypt">
                    Encrypt
                </button>

                <button type="submit" name="action" value="decrypt">
                    Decrypt
                </button>
            </div>

            <?php if ($mode == "running"): ?>
                <div class="result">
                    <h3>Result</h3>
                    <?= htmlspecialchars($result) ?>
                </div>
            <?php endif; ?>
        </form>
    </section>

    <section class="card">
        <h2>About Project</h2>

        <p>
            This Information Security project demonstrates
            two classical encryption techniques:
            Book Cipher and Running Key Cipher.
        </p>

        <p>
            The Book Cipher uses word positions from
            a reference text, while the Running Key Cipher
            uses alphabetic mathematical operations.
        </p>
    </section>

</main>

<footer>
    Book & Running Key Cipher |
    Information Security Project
</footer>

</body>
</html>
