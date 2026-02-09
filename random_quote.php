<?php
/**
 * Random Quote Generator
 * Displays a random quote from a collection of 10 quotes
 */

// Array of 10 quotes
$quotes = [
    "The only way to do great work is to love what you do. - Steve Jobs",
    "Innovation distinguishes between a leader and a follower. - Steve Jobs",
    "Life is what happens when you're busy making other plans. - John Lennon",
    "The future belongs to those who believe in the beauty of their dreams. - Eleanor Roosevelt",
    "It is during our darkest moments that we must focus to see the light. - Aristotle",
    "The only impossible journey is the one you never begin. - Tony Robbins",
    "In the middle of difficulty lies opportunity. - Albert Einstein",
    "Success is not final, failure is not fatal: it is the courage to continue that counts. - Winston Churchill",
    "Believe you can and you're halfway there. - Theodore Roosevelt",
    "The best time to plant a tree was 20 years ago. The second best time is now. - Chinese Proverb"
];

// Get a random quote
$randomQuote = $quotes[array_rand($quotes)];

// Display the random quote
echo "<!DOCTYPE html>\n";
echo "<html lang=\"en\">\n";
echo "<head>\n";
echo "    <meta charset=\"UTF-8\">\n";
echo "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n";
echo "    <title>Random Quote Generator</title>\n";
echo "    <style>\n";
echo "        body {\n";
echo "            font-family: Arial, sans-serif;\n";
echo "            display: flex;\n";
echo "            justify-content: center;\n";
echo "            align-items: center;\n";
echo "            min-height: 100vh;\n";
echo "            margin: 0;\n";
echo "            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);\n";
echo "        }\n";
echo "        .quote-container {\n";
echo "            background: white;\n";
echo "            padding: 40px;\n";
echo "            border-radius: 10px;\n";
echo "            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);\n";
echo "            max-width: 600px;\n";
echo "            text-align: center;\n";
echo "        }\n";
echo "        .quote {\n";
echo "            font-size: 24px;\n";
echo "            color: #333;\n";
echo "            font-style: italic;\n";
echo "            line-height: 1.6;\n";
echo "            margin-bottom: 20px;\n";
echo "        }\n";
echo "        .refresh-btn {\n";
echo "            background: #667eea;\n";
echo "            color: white;\n";
echo "            border: none;\n";
echo "            padding: 12px 30px;\n";
echo "            font-size: 16px;\n";
echo "            border-radius: 5px;\n";
echo "            cursor: pointer;\n";
echo "            transition: background 0.3s;\n";
echo "        }\n";
echo "        .refresh-btn:hover {\n";
echo "            background: #764ba2;\n";
echo "        }\n";
echo "    </style>\n";
echo "</head>\n";
echo "<body>\n";
echo "    <div class=\"quote-container\">\n";
echo "        <h1>Random Quote Generator</h1>\n";
echo "        <div class=\"quote\">\"" . htmlspecialchars($randomQuote) . "\"</div>\n";
echo "        <form method=\"GET\">\n";
echo "            <button type=\"submit\" class=\"refresh-btn\">Get New Quote</button>\n";
echo "        </form>\n";
echo "    </div>\n";
echo "</body>\n";
echo "</html>\n";
?>
