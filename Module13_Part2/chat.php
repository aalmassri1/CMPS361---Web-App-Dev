<?php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['answer' => 'Please send your question using POST.']);
    exit;
}

$question = $_POST['question'] ?? '';
$question = is_string($question) ? trim($question, " \t\n\r?!.") : '';

if ($question === '') {
    http_response_code(400);
    echo json_encode(['answer' => 'Please type a question.']);
    exit;
}

try {
    require __DIR__ . '/db.php';

    // $1 passes the user's question separately from the SQL.
    $result = pg_query_params(
        $connection,
        "SELECT answer FROM chatbot_faq
         WHERE lower(rtrim(question, '?!.')) = lower($1)",
        [$question]
    );

    if ($result === false) {
        throw new RuntimeException('Could not look up the question.');
    }

    $row = pg_fetch_assoc($result);
    $answer = $row['answer'] ?? "I'm sorry, I don't know the answer to that.";

    echo json_encode(['answer' => $answer]);
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['answer' => 'The chatbot could not reach its knowledge base.']);
}