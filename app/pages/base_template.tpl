<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{block name='title'}{/block}</title>
    <link rel="stylesheet" href="../../css/general.css">
    {block name='styles'}{/block}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    {block name='scripts'}{/block}
</head>

<body>

    <header class="site-header">
        <div class="logo">App</div>
    </header>

    <main class="container">
        {block name='content'}{/block}
    </main>

    <footer>
        <div>
            <p>Copyright.</p>
        </div>
    </footer>

</body>

</html>