<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// cadastrar.php - recebe o formulário do GEEKLOV e grava no banco

require __DIR__ . '/conexao.php'; // inclui a conexão com o banco

function pagina(string $titulo, string $mensagem, bool $sucesso): void
{
    $cor = $sucesso ? 'text-emerald-500' : 'text-red-500';
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<title>GEEKLOV</title><script src="https://cdn.tailwindcss.com"></script></head>'
       . '<body class="bg-zinc-950 text-white min-h-screen flex items-center justify-center p-4">'
       . '<div class="max-w-md w-full bg-zinc-900 border border-zinc-800 p-6 rounded-2xl text-center">'
       . '<h1 class="text-xl font-bold ' . $cor . ' mb-2">' . htmlspecialchars($titulo) . '</h1>'
       . '<p class="text-sm text-zinc-300 mb-4">' . htmlspecialchars($mensagem) . '</p>'
       . '<a href="cadastro.html" class="inline-block bg-emerald-500 text-black font-bold py-2 px-4 rounded-lg text-sm">Voltar</a>'
       . '</div></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.html');
    exit;
}

// 1. Coleta e limpeza
$nome     = trim($_POST['nome'] ?? '');
$email    = trim($_POST['email'] ?? '');
$senha    = $_POST['senha'] ?? '';
$nasc     = $_POST['data_nascimento'] ?? '';
$genero   = $_POST['genero'] ?? '';
$objetivo = $_POST['objetivo'] ?? '';
$artista  = trim($_POST['artista_favorito'] ?? '');
$estilos  = $_POST['generos'] ?? [];

// 2. Validações
$generosValidos   = ['Homem', 'Mulher', 'Outro'];
$objetivosValidos = ['Relacionamento', 'Cia para Shows', 'Novas Amizades'];
$estilosValidos   = ['Rock', 'Pop', 'Indie', 'Geek/OST'];

if ($nome === '' || $email === '' || $senha === '' || $nasc === '' || $artista === '') {
    pagina('Erro', 'Preencha todos os campos obrigatórios.', false);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    pagina('Erro', 'E-mail inválido.', false);
}
if (strlen($senha) < 8) {
    pagina('Erro', 'A senha precisa ter pelo menos 8 caracteres.', false);
}
if (!in_array($genero, $generosValidos, true) || !in_array($objetivo, $objetivosValidos, true)) {
    pagina('Erro', 'Opção inválida no formulário.', false);
}

// Maioridade (site de relacionamento: somente 18+)
$dataNasc = DateTime::createFromFormat('Y-m-d', $nasc);
if (!$dataNasc || $dataNasc->format('Y-m-d') !== $nasc) {
    pagina('Erro', 'Data de nascimento inválida.', false);
}
if ($dataNasc->diff(new DateTime('today'))->y < 18) {
    pagina('Erro', 'O cadastro é permitido apenas para maiores de 18 anos.', false);
}

// Mantém só estilos permitidos
if (!is_array($estilos)) {
    $estilos = [];
}
$estilos = array_values(array_intersect($estilos, $estilosValidos));
$estilosTexto = implode(',', $estilos);

// 3. Gravação
try {
    // E-mail já cadastrado?
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        pagina('Erro', 'Este e-mail já está cadastrado.', false);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO usuarios
         (nome, email, senha_hash, data_nascimento, genero, objetivo, artista_favorito, estilos_musicais)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $nome,
        $email,
        password_hash($senha, PASSWORD_DEFAULT), // nunca salve a senha em texto puro
        $nasc,
        $genero,
        $objetivo,
        $artista,
        $estilosTexto,
    ]);

    pagina('Perfil criado! 🎵', 'Seu cadastro no GEEKLOV foi realizado com sucesso.', true);
} catch (PDOException $e) {
    error_log('Erro no cadastro: ' . $e->getMessage());
    pagina('Erro', 'Não foi possível concluir o cadastro. Tente novamente.', false);
}