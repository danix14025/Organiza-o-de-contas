<?php
// Script para gerar ícones do PWA
// Acesse: http://localhost/controle_gastos_project/gerar_icones.php

function criarIcone($tamanho, $arquivo) {
    // Criar imagem
    $img = imagecreatetruecolor($tamanho, $tamanho);
    
    // Cores
    $preto = imagecolorallocate($img, 0, 0, 0);
    $dourado = imagecolorallocate($img, 212, 175, 55);
    $dourado_claro = imagecolorallocate($img, 255, 215, 0);
    
    // Fundo preto
    imagefill($img, 0, 0, $preto);
    
    // Desenhar círculo dourado
    $raio = $tamanho * 0.4;
    $centro = $tamanho / 2;
    imagefilledellipse($img, $centro, $centro, $raio * 2, $raio * 2, $dourado);
    
    // Desenhar símbolo de dinheiro (💰 ou R$)
    // Desenhar círculo interno para o símbolo
    $raio_interno = $raio * 0.6;
    imagefilledellipse($img, $centro, $centro, $raio_interno * 2, $raio_interno * 2, $preto);
    
    // Desenhar "R$" usando fonte built-in (mais compatível)
    $texto = "R$";
    $tamanho_fonte = 5; // Fonte built-in maior
    if ($tamanho >= 512) {
        $tamanho_fonte = 5;
    } elseif ($tamanho >= 256) {
        $tamanho_fonte = 4;
    } else {
        $tamanho_fonte = 3;
    }
    
    // Calcular posição centralizada
    $largura_texto = imagefontwidth($tamanho_fonte) * strlen($texto);
    $altura_texto = imagefontheight($tamanho_fonte);
    $x = $centro - ($largura_texto / 2);
    $y = $centro - ($altura_texto / 2);
    
    imagestring($img, $tamanho_fonte, $x, $y, $texto, $dourado_claro);
    
    // Adicionar borda dourada
    imagerectangle($img, 2, 2, $tamanho-3, $tamanho-3, $dourado_claro);
    
    // Salvar imagem
    imagepng($img, $arquivo);
    imagedestroy($img);
    
    return file_exists($arquivo);
}

// Verificar se GD está disponível
if (!function_exists('imagecreatetruecolor')) {
    die('Erro: Biblioteca GD não está instalada. Instale a extensão GD do PHP.');
}

// Gerar ícones
$icones_gerados = [];

// Ícone 192x192
if (criarIcone(192, 'icon-192.png')) {
    $icones_gerados[] = 'icon-192.png (192x192)';
}

// Ícone 512x512
if (criarIcone(512, 'icon-512.png')) {
    $icones_gerados[] = 'icon-512.png (512x512)';
}

// Página de resultado
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ícones Gerados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #d4af37;
        }
        .success {
            color: #0a0;
            font-weight: bold;
            margin: 20px 0;
        }
        .preview {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin: 30px 0;
        }
        .preview img {
            border: 2px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #d4af37;
            color: #000;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 10px;
        }
        .btn:hover {
            background: #b8941f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Ícones Gerados com Sucesso!</h1>
        
        <?php if (count($icones_gerados) > 0): ?>
            <div class="success">
                ✓ <?php echo implode('<br>✓ ', $icones_gerados); ?>
            </div>
            
            <div class="preview">
                <?php if (file_exists('icon-192.png')): ?>
                    <div>
                        <h3>192x192</h3>
                        <img src="icon-192.png" alt="Ícone 192x192" width="192" height="192">
                    </div>
                <?php endif; ?>
                
                <?php if (file_exists('icon-512.png')): ?>
                    <div>
                        <h3>512x512</h3>
                        <img src="icon-512.png" alt="Ícone 512x512" width="256" height="256" style="max-width:256px;">
                    </div>
                <?php endif; ?>
            </div>
            
            <p>Os ícones foram criados na raiz do projeto e estão prontos para uso!</p>
            <a href="app.html" class="btn">Abrir Aplicativo</a>
        <?php else: ?>
            <div style="color: #a00;">
                ❌ Erro ao gerar ícones. Verifique se a biblioteca GD está instalada.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

