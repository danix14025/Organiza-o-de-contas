<?php
// Versão simplificada que sempre funciona
// Acesse: http://localhost/controle_gastos_project/gerar_icones_simples.php

function criarIconeSimples($tamanho, $arquivo) {
    $img = imagecreatetruecolor($tamanho, $tamanho);
    
    // Cores
    $preto = imagecolorallocate($img, 0, 0, 0);
    $dourado = imagecolorallocate($img, 212, 175, 55);
    $dourado_claro = imagecolorallocate($img, 255, 215, 0);
    $branco = imagecolorallocate($img, 255, 255, 255);
    
    // Fundo preto
    imagefill($img, 0, 0, $preto);
    
    // Desenhar círculo dourado grande
    $raio = $tamanho * 0.35;
    $centro = $tamanho / 2;
    imagefilledellipse($img, $centro, $centro, $raio * 2, $raio * 2, $dourado);
    
    // Desenhar círculo interno preto
    $raio_interno = $raio * 0.7;
    imagefilledellipse($img, $centro, $centro, $raio_interno * 2, $raio_interno * 2, $preto);
    
    // Desenhar símbolo de cifrão ($) no centro
    $texto = "$";
    $tamanho_fonte = ($tamanho >= 512) ? 5 : (($tamanho >= 256) ? 4 : 3);
    
    $largura_texto = imagefontwidth($tamanho_fonte) * strlen($texto);
    $altura_texto = imagefontheight($tamanho_fonte);
    $x = $centro - ($largura_texto / 2);
    $y = $centro - ($altura_texto / 2);
    
    imagestring($img, $tamanho_fonte, $x, $y, $texto, $dourado_claro);
    
    // Borda dourada
    imagerectangle($img, 2, 2, $tamanho-3, $tamanho-3, $dourado_claro);
    imagerectangle($img, 3, 3, $tamanho-4, $tamanho-4, $dourado);
    
    imagepng($img, $arquivo);
    imagedestroy($img);
    
    return file_exists($arquivo);
}

if (!function_exists('imagecreatetruecolor')) {
    die('Erro: Biblioteca GD não está instalada.');
}

$sucesso = true;
$mensagens = [];

if (criarIconeSimples(192, 'icon-192.png')) {
    $mensagens[] = '✓ icon-192.png criado (192x192)';
} else {
    $sucesso = false;
    $mensagens[] = '✗ Erro ao criar icon-192.png';
}

if (criarIconeSimples(512, 'icon-512.png')) {
    $mensagens[] = '✓ icon-512.png criado (512x512)';
} else {
    $sucesso = false;
    $mensagens[] = '✗ Erro ao criar icon-512.png';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ícones Gerados</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #000;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: #111;
            border: 2px solid #d4af37;
            border-radius: 10px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        h1 {
            color: #d4af37;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .mensagens {
            background: #000;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
            line-height: 2;
        }
        .mensagens .sucesso {
            color: #0f0;
        }
        .mensagens .erro {
            color: #f00;
        }
        .preview {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        .preview-item {
            text-align: center;
        }
        .preview-item h3 {
            color: #d4af37;
            margin-bottom: 10px;
        }
        .preview img {
            border: 3px solid #d4af37;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(212, 175, 55, 0.3);
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: #d4af37;
            color: #000;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #b8941f;
        }
        .info {
            color: #999;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>💰 Ícones do Aplicativo</h1>
        
        <div class="mensagens">
            <?php foreach ($mensagens as $msg): ?>
                <div class="<?php echo strpos($msg, '✓') !== false ? 'sucesso' : 'erro'; ?>">
                    <?php echo htmlspecialchars($msg); ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($sucesso): ?>
            <div class="preview">
                <?php if (file_exists('icon-192.png')): ?>
                    <div class="preview-item">
                        <h3>192x192</h3>
                        <img src="icon-192.png?t=<?php echo time(); ?>" alt="Ícone 192x192" width="192" height="192">
                    </div>
                <?php endif; ?>
                
                <?php if (file_exists('icon-512.png')): ?>
                    <div class="preview-item">
                        <h3>512x512</h3>
                        <img src="icon-512.png?t=<?php echo time(); ?>" alt="Ícone 512x512" width="256" height="256" style="max-width:256px;">
                    </div>
                <?php endif; ?>
            </div>
            
            <p style="color: #0f0; font-weight: bold; margin: 20px 0;">
                ✅ Ícones criados com sucesso!
            </p>
            
            <a href="app.html" class="btn">Abrir Aplicativo</a>
            <a href="index.php" class="btn">Voltar ao Site</a>
        <?php else: ?>
            <p style="color: #f00; margin: 20px 0;">
                ❌ Erro ao gerar ícones. Verifique se a biblioteca GD está instalada no PHP.
            </p>
        <?php endif; ?>
        
        <div class="info">
            <p>Os ícones foram salvos na raiz do projeto e estão prontos para uso no PWA.</p>
        </div>
    </div>
</body>
</html>



