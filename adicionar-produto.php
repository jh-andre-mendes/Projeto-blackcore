
<?php
extract($_POST);
include "cons.php";
require_once "DLL.php";
session_start();

if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.html");
    exit;
}


if (isset($Adicionarproduto)) {
    if (empty($nome) || empty($descricao_anuncio) || empty($descricao) || empty($preco) || empty($categoria) || empty($especificacoes)) {
        echo "<script>alert('Preencha todos os campos obrigatórios.'); window.history.back();</script>";
        exit;
    }
    if ($preco <= 0) {
        echo "<script>alert('Informe um preço válido maior que zero.'); window.history.back();</script>";
        exit;
    }

    $nome      = trim($nome);
    $resumo    = trim($descricao_anuncio);
    $descricao = trim($descricao);
    $preco     = (float) ($preco);
    $categoria = (int) ($categoria);

    $especificacoes = str_replace("\r\n", "\n", $especificacoes);
    $especificacoes = str_replace(";", ",", $especificacoes);
    $especificacoes = str_replace("\n", ";", $especificacoes);
    $especificacoes = trim($especificacoes, ";");

    if (mb_strlen($descricao) > 1200) {
        echo "<script>alert('A descrição pode ter no máximo 1.200 caracteres.'); window.history.back();</script>";
        exit;
    }


    if (!isset($_FILES['imagem']) || !is_array($_FILES['imagem'])) {
        echo "<script>alert('Arquivo não recebido. Verifique o php.ini.'); window.history.back();</script>";
        exit;
    }

    $arquivo = $_FILES['imagem'];

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Falha no upload. Código: " . $arquivo['error'] . "'); window.history.back();</script>";
        exit;
    }

    $limite = 2 * 1024 * 1024;
    if ($arquivo['size'] <= 0 || $arquivo['size'] > $limite) {
        echo "<script>alert('A imagem deve ter até 2 MiB.'); window.history.back();</script>";
        exit;
    }

    $tipos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
    ];

    $info = finfo_open(FILEINFO_MIME_TYPE);
    if ($info === false) {
        echo "<script>alert('A verificação de arquivo falhou.'); window.history.back();</script>";
        exit;
    }

    $mime = finfo_file($info, $arquivo['tmp_name']);
    finfo_close($info);

    if ($mime == false || !isset($tipos[$mime])) {
        echo "<script>alert('Formato inválido: use JPG, PNG ou JPEG.'); window.history.back();</script>";
        exit;
    }

    $pasta = __DIR__ . '/Imagens/';

    if (!is_dir($pasta)) {
        if (!mkdir($pasta, 0755, true)) {
            echo "<script>alert('Não foi possível criar a pasta Imagens.'); window.history.back();</script>";
            exit;
        }
    }

    $origem  = $arquivo['tmp_name'];

    $consulta = "INSERT INTO produtos (nome, descricao_anuncio, `descriçao`, categoria_id, especificacoes, `preço`, imagem) VALUES ('$nome', '$resumo', '$descricao', $categoria, '$especificacoes', '$preco', '')";
    banco($server, $user, $password, $db, $consulta);

    $sql_verefica = "SELECT MAX(id) AS id FROM produtos";
    $resultado = banco($server, $user, $password, $db, $sql_verefica);
    $linha = $resultado->fetch_assoc();
    $id = (int) $linha['id'];

    $nomeNovo = $id . '.' . $tipos[$mime];
    $destino = $pasta . $nomeNovo;

    if (!move_uploaded_file($origem, $destino)) {
        $consulta = "DELETE FROM produtos WHERE id = $id";
        banco($server, $user, $password, $db, $consulta);
        echo "<script>alert('Erro ao mover o arquivo para a pasta.'); window.history.back();</script>";
        exit;
    }

    $caminho = 'Imagens/' . $nomeNovo;
    $consulta = "UPDATE produtos SET imagem = '$caminho' WHERE id = $id";
    banco($server, $user, $password, $db, $consulta);

    echo "<script>alert('Produto cadastrado com sucesso!'); window.location.href='admin.php';</script>";

} elseif (isset($Alterarproduto)) {

    if (empty($nome) || empty($descricao_anuncio) || empty($descricao) || empty($preco) || empty($categoria) || empty($especificacoes)) {
        echo "<script>alert('Preencha todos os campos obrigatórios.'); window.history.back();</script>";
        exit;
    }
    if ($preco <= 0) {
        echo "<script>alert('Informe um preço válido maior que zero.'); window.history.back();</script>";
        exit;
    }

    $nome      = trim($nome);
    $resumo    = trim($descricao_anuncio);
    $descricao = trim($descricao);
    $preco     = (float) ($preco);
    $categoria = (int) ($categoria);

    $especificacoes = str_replace("\r\n", "\n", $especificacoes);
    $especificacoes = str_replace(";", ",", $especificacoes);
    $especificacoes = str_replace("\n", ";", $especificacoes);
    $especificacoes = trim($especificacoes, ";");

    if (mb_strlen($descricao) > 1200) {
        echo "<script>alert('A descrição pode ter no máximo 1.200 caracteres.'); window.history.back();</script>";
        exit;
    }


    if (!isset($_FILES['imagem']) || !is_array($_FILES['imagem'])) {
        echo "<script>alert('Arquivo não recebido. Verifique o php.ini.'); window.history.back();</script>";
        exit;
    }

    $arquivo = $_FILES['imagem'];

    if ($arquivo['error'] == UPLOAD_ERR_NO_FILE) {

        $consulta = "UPDATE produtos SET nome = '$nome', descricao_anuncio = '$resumo', `descriçao` = '$descricao', categoria_id = $categoria, especificacoes = '$especificacoes', `preço` = '$preco' WHERE id = $id";

        banco($server, $user, $password, $db, $consulta);

    } else {

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            echo "<script>alert('Falha no upload. Código: " . $arquivo['error'] . "'); window.history.back();</script>";
            exit;
        }

        $limite = 2 * 1024 * 1024;
        if ($arquivo['size'] <= 0 || $arquivo['size'] > $limite) {
            echo "<script>alert('A imagem deve ter até 2 MiB.'); window.history.back();</script>";
            exit;
        }

        $tipos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
        ];

        $info = finfo_open(FILEINFO_MIME_TYPE);
        if ($info === false) {
            echo "<script>alert('A verificação de arquivo falhou.'); window.history.back();</script>";
            exit;
        }

        $mime = finfo_file($info, $arquivo['tmp_name']);
        finfo_close($info);

        if ($mime == false || !isset($tipos[$mime])) {
            echo "<script>alert('Formato inválido: use JPG, PNG ou JPEG.'); window.history.back();</script>";
            exit;
        }

        $pasta = __DIR__ . '/Imagens/';

        if (!is_dir($pasta)) {
            if (!mkdir($pasta, 0755, true)) {
                echo "<script>alert('Não foi possível criar a pasta Imagens.'); window.history.back();</script>";
                exit;
            }
        }

        $origem = $arquivo['tmp_name'];

        $nomeNovo = $id . '.' . $tipos[$mime];
        $destino = $pasta . $nomeNovo;

        if (!move_uploaded_file($origem, $destino)) {
            echo "<script>alert('Erro ao mover o arquivo para a pasta.'); window.history.back();</script>";
            exit;
        }

        $caminho = 'Imagens/' . $nomeNovo;

        $consulta = "UPDATE produtos SET nome = '$nome', descricao_anuncio = '$resumo', `descriçao` = '$descricao', categoria_id = $categoria, especificacoes = '$especificacoes', `preço` = '$preco', imagem = '$caminho' WHERE id = $id";

        banco($server, $user, $password, $db, $consulta);
    }

    echo "<script>alert('Produto alterado com sucesso!'); window.location.href='admin.php';</script>";

} elseif (isset($Excluirproduto)) {
    $sql_verefica = "SELECT imagem FROM produtos WHERE id = $id";
    $resultado = banco($server, $user, $password, $db, $sql_verefica);
    $linha = $resultado->fetch_assoc();

    $imagem = $linha['imagem'];

    if (!empty($imagem)) {
        $arquivo = __DIR__ . '/' . $imagem;

        if (file_exists($arquivo)) {
            unlink($arquivo);
        }
    }

    $consulta = "DELETE FROM produtos WHERE id = $id";
    $banco = banco($server, $user, $password, $db, $consulta);

    echo "<script>
                alert('Produto excluído com sucesso!');
                window.location.href = 'admin.php';
              </script>";

}elseif (isset($Adicionarcategoria)) {

    if (empty($nome) || empty($descricao)) {
        echo "<script>alert('Preencha todos os campos obrigatórios.'); window.history.back();</script>";
        exit;
    }

    $nome      = trim($nome);
    $descricao = trim($descricao);

    if (mb_strlen($nome) > 60) {
        echo "<script>alert('O nome pode ter no máximo 60 caracteres.'); window.history.back();</script>";
        exit;
    }

    if (mb_strlen($descricao) > 300) {
        echo "<script>alert('A descrição pode ter no máximo 300 caracteres.'); window.history.back();</script>";
        exit;
    }

    if (!isset($_FILES['imagem']) || !is_array($_FILES['imagem'])) {
        echo "<script>alert('Arquivo não recebido. Verifique o php.ini.'); window.history.back();</script>";
        exit;
    }

    $arquivo = $_FILES['imagem'];

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Falha no upload. Código: " . $arquivo['error'] . "'); window.history.back();</script>";
        exit;
    }

    $limite = 2 * 1024 * 1024;

    if ($arquivo['size'] <= 0 || $arquivo['size'] > $limite) {
        echo "<script>alert('A imagem deve ter até 2 MiB.'); window.history.back();</script>";
        exit;
    }

    $tipos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
    ];

    $info = finfo_open(FILEINFO_MIME_TYPE);

    if ($info === false) {
        echo "<script>alert('A verificação de arquivo falhou.'); window.history.back();</script>";
        exit;
    }

    $mime = finfo_file($info, $arquivo['tmp_name']);
    finfo_close($info);

    if ($mime === false || !isset($tipos[$mime])) {
        echo "<script>alert('Formato inválido: use JPG ou PNG.'); window.history.back();</script>";
        exit;
    }

    $pasta = __DIR__ . '/Imagens/';

    if (!is_dir($pasta)) {
        if (!mkdir($pasta, 0755, true)) {
            echo "<script>alert('Não foi possível criar a pasta Imagens.'); window.history.back();</script>";
            exit;
        }
    }

    $origem = $arquivo['tmp_name'];

    $consulta = "INSERT INTO categoria (nome, descricao, imagem)
                 VALUES ('$nome', '$descricao', '')";
    banco($server, $user, $password, $db, $consulta);

    $sql_verefica = "SELECT MAX(id) AS id FROM categoria";
    $resultado = banco($server, $user, $password, $db, $sql_verefica);
    $linha = $resultado->fetch_assoc();
    $id = (int) $linha['id'];

    // Usa o nome da categoria como nome do arquivo
    $nomeArquivo = strtolower($nome);
    $nomeArquivo = str_replace(' ', '_', $nomeArquivo);
    $nomeArquivo = preg_replace('/[^a-z0-9_-]/', '', $nomeArquivo);

    $nomeNovo = $nomeArquivo . '.' . $tipos[$mime];
    $destino = $pasta . $nomeNovo;

    if (!move_uploaded_file($origem, $destino)) {
        $consulta = "DELETE FROM categoria WHERE id = $id";
        banco($server, $user, $password, $db, $consulta);

        echo "<script>alert('Erro ao mover o arquivo para a pasta.'); window.history.back();</script>";
        exit;
    }

    $caminho = 'Imagens/' . $nomeNovo;
    $consulta = "UPDATE categoria SET imagem = '$caminho' WHERE id = $id";
    banco($server, $user, $password, $db, $consulta);

    echo "<script>alert('Categoria adicionada com sucesso!'); window.location.href='admin.php';</script>";

}elseif (isset($Alterarcategoria)) {

    if (empty($nome) || empty($descricao)) {
        echo "<script>alert('Preencha todos os campos obrigatórios.'); window.history.back();</script>";
        exit;
    }

    $nome = trim($nome);
    $descricao = trim($descricao);

    if (mb_strlen($nome) > 60) {
        echo "<script>alert('O nome pode ter no máximo 60 caracteres.'); window.history.back();</script>";
        exit;
    }

    if (mb_strlen($descricao) > 300) {
        echo "<script>alert('A descrição pode ter no máximo 300 caracteres.'); window.history.back();</script>";
        exit;
    }

    $sql_verefica = "SELECT imagem FROM categoria WHERE id = $id";
    $resultado = banco($server, $user, $password, $db, $sql_verefica);
    $linha = $resultado->fetch_assoc();
    $imagemAtual = $linha['imagem'];

    $pasta = __DIR__ . '/Imagens/';
    $caminho = $imagemAtual;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] != UPLOAD_ERR_NO_FILE) {

        $arquivo = $_FILES['imagem'];

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            echo "<script>alert('Falha no upload.'); window.history.back();</script>";
            exit;
        }

        $limite = 2 * 1024 * 1024;

        if ($arquivo['size'] <= 0 || $arquivo['size'] > $limite) {
            echo "<script>alert('A imagem deve ter até 2 MiB.'); window.history.back();</script>";
            exit;
        }

        $tipos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        $info = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($info, $arquivo['tmp_name']);
        finfo_close($info);

        if (!isset($tipos[$mime])) {
            echo "<script>alert('Formato inválido: use JPG ou PNG.'); window.history.back();</script>";
            exit;
        }

        $nomeArquivo = strtolower($nome);
        $nomeArquivo = str_replace(' ', '_', $nomeArquivo);
        $nomeArquivo = preg_replace('/[^a-z0-9_-]/', '', $nomeArquivo);
        $nomeNovo = $nomeArquivo . '.' . $tipos[$mime];

        $destino = $pasta . $nomeNovo;

        if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
            echo "<script>alert('Erro ao salvar a imagem.'); window.history.back();</script>";
            exit;
        }

        $caminho = 'Imagens/' . $nomeNovo;

    } elseif (!empty($imagemAtual)) {

        $extensao = pathinfo($imagemAtual, PATHINFO_EXTENSION);

        $nomeArquivo = strtolower($nome);
        $nomeArquivo = str_replace(' ', '_', $nomeArquivo);
        $nomeArquivo = preg_replace('/[^a-z0-9_-]/', '', $nomeArquivo);
        $nomeNovo = $nomeArquivo . '.' . $extensao;

        $arquivoAntigo = __DIR__ . '/' . $imagemAtual;
        $arquivoNovo = $pasta . $nomeNovo;

        if (file_exists($arquivoAntigo) && $arquivoAntigo != $arquivoNovo) {
            rename($arquivoAntigo, $arquivoNovo);
        }

        $caminho = 'Imagens/' . $nomeNovo;
    }

    $consulta = "UPDATE categoria SET nome = '$nome', descricao = '$descricao', imagem = '$caminho' WHERE id = $id";
    banco($server, $user, $password, $db, $consulta);

    echo "<script>alert('Categoria alterada com sucesso!'); window.location.href='admin.php';</script>";

}elseif (isset($Excluircategoria)) {
    $sql_verefica = "SELECT imagem FROM categoria WHERE id = $id";
    $resultado = banco($server, $user, $password, $db, $sql_verefica);
    $linha = $resultado->fetch_assoc();

    $imagem = $linha['imagem'];

    if (!empty($imagem)) {
        $arquivo = __DIR__ . '/' . $imagem;

        if (file_exists($arquivo)) {
            unlink($arquivo);
        }
    }

    $consulta = "DELETE FROM categoria WHERE id = $id";
    banco($server, $user, $password, $db, $consulta);

    echo "<script>
                alert('Categoria excluída com sucesso!');
                window.location.href = 'admin.php';
              </script>";
}

?>
