# 📱 Aplicativo Controle de Gastos

Aplicativo mobile (PWA) para controle de gastos pessoais.

## 🚀 Como Usar

### 1. Acessar o Aplicativo

Abra no navegador:
```
http://localhost/controle_gastos_project/app.html
```

### 2. Instalar como App (PWA)

#### No Android (Chrome):
1. Abra o aplicativo no Chrome
2. Toque no menu (3 pontos)
3. Selecione "Adicionar à tela inicial"
4. O app será instalado como um aplicativo nativo

#### No iPhone (Safari):
1. Abra o aplicativo no Safari
2. Toque no botão de compartilhar
3. Selecione "Adicionar à Tela de Início"
4. O app será instalado

#### No Desktop (Chrome/Edge):
1. Abra o aplicativo no navegador
2. Clique no ícone de instalação na barra de endereços
3. Ou vá em Menu > Instalar aplicativo

### 3. Criar Ícones do App

Os ícones são necessários para a instalação. Você pode:

**Opção 1: Criar manualmente**
- Crie dois arquivos PNG:
  - `icon-192.png` (192x192 pixels)
  - `icon-512.png` (512x512 pixels)
- Coloque na raiz do projeto

**Opção 2: Usar gerador online**
- Acesse: https://www.pwabuilder.com/imageGenerator
- Gere os ícones e baixe
- Renomeie e coloque na raiz do projeto

**Opção 3: Usar imagem temporária**
- O app funcionará sem os ícones, mas não terá ícone na tela inicial

## 📋 Funcionalidades

✅ Login e Registro de usuários
✅ Dashboard com estatísticas e gráficos
✅ Cadastro de gastos com parcelas
✅ Visualização de parcelas do mês
✅ Marcar parcelas como pagas
✅ Interface mobile responsiva
✅ Funcionalidade offline (cache)
✅ Design moderno e intuitivo

## 🔧 Estrutura da API

### Endpoints Disponíveis:

- `GET /api/auth.php?action=check` - Verificar autenticação
- `POST /api/auth.php?action=login` - Fazer login
- `POST /api/auth.php?action=register` - Criar conta
- `GET /api/auth.php?action=logout` - Fazer logout

- `GET /api/dashboard.php` - Dados do dashboard
- `GET /api/gastos.php` - Listar gastos
- `POST /api/gastos.php` - Criar gasto
- `DELETE /api/gastos.php?id=X` - Excluir gasto

- `GET /api/parcelas.php?mes=X&ano=Y` - Listar parcelas
- `POST /api/parcelas.php` - Marcar parcela como paga

- `GET /api/categorias.php` - Listar categorias

## 📱 Compatibilidade

- ✅ Android (Chrome, Firefox, Edge)
- ✅ iOS (Safari)
- ✅ Desktop (Chrome, Edge, Firefox)
- ✅ Funciona offline após primeiro acesso

## 🎨 Personalização

Para personalizar o app, edite:
- `app.css` - Estilos e cores
- `app.js` - Lógica e funcionalidades
- `manifest.json` - Configurações do PWA

## ⚠️ Notas Importantes

1. O banco de dados deve estar criado e configurado
2. O XAMPP deve estar rodando (Apache e MySQL)
3. Os ícones são opcionais mas recomendados
4. Para produção, configure HTTPS (PWA requer HTTPS em produção)

## 🐛 Solução de Problemas

**App não instala:**
- Verifique se está usando HTTPS ou localhost
- Verifique se o manifest.json está acessível
- Verifique o console do navegador para erros

**Erro de conexão:**
- Verifique se o XAMPP está rodando
- Verifique se o banco de dados está criado
- Verifique os caminhos da API no app.js

**Service Worker não funciona:**
- Verifique se está usando HTTPS ou localhost
- Limpe o cache do navegador
- Verifique o console para erros



