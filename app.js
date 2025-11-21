const API_BASE = '/controle_gastos_project/api';

let currentUser = null;
let currentMonth = new Date().getMonth() + 1;
let currentYear = new Date().getFullYear();
let chart = null;

// Inicialização
document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
    loadCategorias();
    registerServiceWorker();
    updateMonthDisplay();
});

// Service Worker
function registerServiceWorker() {
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/controle_gastos_project/service-worker.js')
            .then(() => console.log('Service Worker registrado'))
            .catch(err => console.log('Erro ao registrar SW:', err));
    }
}

// Autenticação
async function checkAuth() {
    try {
        const response = await fetch(`${API_BASE}/auth.php?action=check`);
        const data = await response.json();
        if (data.success) {
            currentUser = data.user;
            showMainScreen();
            loadDashboard();
        } else {
            showLogin();
        }
    } catch (error) {
        console.error('Erro ao verificar auth:', error);
        showLogin();
    }
}

function showLogin() {
    document.getElementById('loginScreen').classList.add('active');
    document.getElementById('registerScreen').classList.remove('active');
    document.getElementById('mainScreen').classList.remove('active');
}

function showRegister() {
    document.getElementById('loginScreen').classList.remove('active');
    document.getElementById('registerScreen').classList.add('active');
    document.getElementById('mainScreen').classList.remove('active');
}

function showMainScreen() {
    document.getElementById('loginScreen').classList.remove('active');
    document.getElementById('registerScreen').classList.remove('active');
    document.getElementById('mainScreen').classList.add('active');
    if (currentUser) {
        document.getElementById('userName').textContent = `Olá, ${currentUser.nome}!`;
    }
}

// Login
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('loginEmail').value;
    const senha = document.getElementById('loginSenha').value;
    
    try {
        const response = await fetch(`${API_BASE}/auth.php?action=login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, senha })
        });
        const data = await response.json();
        
        if (data.success) {
            currentUser = data.user;
            showMainScreen();
            loadDashboard();
        } else {
            showError('loginError', data.message || 'Erro ao fazer login');
        }
    } catch (error) {
        showError('loginError', 'Erro de conexão');
    }
});

// Registro
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const nome = document.getElementById('registerNome').value;
    const email = document.getElementById('registerEmail').value;
    const senha = document.getElementById('registerSenha').value;
    
    try {
        const response = await fetch(`${API_BASE}/auth.php?action=register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nome, email, senha })
        });
        const data = await response.json();
        
        if (data.success) {
            currentUser = data.user;
            showMainScreen();
            loadDashboard();
        } else {
            showError('registerError', data.message || 'Erro ao criar conta');
        }
    } catch (error) {
        showError('registerError', 'Erro de conexão');
    }
});

function showError(id, message) {
    const errorEl = document.getElementById(id);
    errorEl.textContent = message;
    errorEl.classList.add('show');
    setTimeout(() => errorEl.classList.remove('show'), 3000);
}

// Logout
async function logout() {
    try {
        await fetch(`${API_BASE}/auth.php?action=logout`);
        currentUser = null;
        showLogin();
    } catch (error) {
        console.error('Erro ao fazer logout:', error);
    }
}

// Tabs
function showTab(tabName, evt) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    
    if (evt && evt.target) {
        evt.target.classList.add('active');
    } else {
        document.querySelectorAll('.tab').forEach(t => {
            if (t.textContent.toLowerCase().includes(tabName)) {
                t.classList.add('active');
            }
        });
    }
    
    document.getElementById(`tab${tabName.charAt(0).toUpperCase() + tabName.slice(1)}`).classList.add('active');
    
    if (tabName === 'dashboard') {
        loadDashboard();
    } else if (tabName === 'gastos') {
        loadGastos();
    } else if (tabName === 'parcelas') {
        loadParcelas();
    }
}

// Dashboard
async function loadDashboard() {
    try {
        const response = await fetch(`${API_BASE}/dashboard.php`);
        const data = await response.json();
        
        if (data.success) {
            const d = data.dashboard;
            document.getElementById('totalMes').textContent = formatCurrency(d.total_mes);
            document.getElementById('totalGeral').textContent = formatCurrency(d.total_geral);
            document.getElementById('parcelasAtivas').textContent = d.parcelas_ativas;
            
            updateChart(d.grafico.labels, d.grafico.values);
        }
    } catch (error) {
        console.error('Erro ao carregar dashboard:', error);
    }
}

function updateChart(labels, values) {
    const ctx = document.getElementById('chartCanvas').getContext('2d');
    if (chart) {
        chart.destroy();
    }
    chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Gasto (R$)',
                data: values,
                backgroundColor: 'rgba(212, 175, 55, 0.7)',
                borderColor: '#d4af37',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#fff' },
                    grid: { color: '#333' }
                },
                x: {
                    ticks: { color: '#fff' },
                    grid: { color: '#333' }
                }
            },
            plugins: {
                legend: {
                    labels: { color: '#fff' }
                }
            }
        }
    });
}

// Gastos
async function loadGastos() {
    const listEl = document.getElementById('gastosList');
    listEl.innerHTML = '<div class="loading">Carregando...</div>';
    
    try {
        const response = await fetch(`${API_BASE}/gastos.php`);
        const data = await response.json();
        
        if (data.success) {
            if (data.gastos.length === 0) {
                listEl.innerHTML = '<div class="empty-state">Nenhum gasto registrado</div>';
            } else {
                listEl.innerHTML = data.gastos.map(g => `
                    <div class="list-item">
                        <div class="list-item-header">
                            <div class="list-item-title">${escapeHtml(g.descricao)}</div>
                            <div class="list-item-value">R$ ${formatNumber(g.valor)}</div>
                        </div>
                        <div class="list-item-meta">
                            <span>${g.categoria}</span>
                            <span>${formatDate(g.data_gasto)}</span>
                        </div>
                        ${g.parcelas_total > 1 ? `<div style="margin-top:5px; font-size:12px; color:#999;">${g.parcelas_total} parcelas</div>` : ''}
                    </div>
                `).join('');
            }
        }
    } catch (error) {
        listEl.innerHTML = '<div class="error-message show">Erro ao carregar gastos</div>';
    }
}

// Adicionar Gasto
function showAddGasto() {
    document.getElementById('addGastoModal').classList.add('active');
    document.getElementById('gastoData').value = new Date().toISOString().split('T')[0];
}

function closeModal() {
    document.getElementById('addGastoModal').classList.remove('active');
    document.getElementById('addGastoForm').reset();
}

document.getElementById('addGastoForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const gasto = {
        descricao: document.getElementById('gastoDescricao').value,
        valor: parseFloat(document.getElementById('gastoValor').value),
        categoria: document.getElementById('gastoCategoria').value,
        data_gasto: document.getElementById('gastoData').value,
        parcelas: parseInt(document.getElementById('gastoParcelas').value)
    };
    
    try {
        const response = await fetch(`${API_BASE}/gastos.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(gasto)
        });
        const data = await response.json();
        
        if (data.success) {
            closeModal();
            loadGastos();
            loadDashboard();
            showTab('gastos');
        } else {
            alert('Erro ao salvar gasto: ' + data.message);
        }
    } catch (error) {
        alert('Erro de conexão');
    }
});

// Categorias
async function loadCategorias() {
    try {
        const response = await fetch(`${API_BASE}/categorias.php`);
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('gastoCategoria');
            data.categorias.forEach(cat => {
                const option = document.createElement('option');
                option.value = cat;
                option.textContent = cat;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Erro ao carregar categorias:', error);
    }
}

// Parcelas
function changeMonth(delta) {
    currentMonth += delta;
    if (currentMonth < 1) {
        currentMonth = 12;
        currentYear--;
    } else if (currentMonth > 12) {
        currentMonth = 1;
        currentYear++;
    }
    updateMonthDisplay();
    loadParcelas();
}

function updateMonthDisplay() {
    const monthNames = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    document.getElementById('currentMonth').textContent = 
        `${monthNames[currentMonth - 1]} ${currentYear}`;
}

async function loadParcelas() {
    const listEl = document.getElementById('parcelasList');
    listEl.innerHTML = '<div class="loading">Carregando...</div>';
    
    try {
        const response = await fetch(`${API_BASE}/parcelas.php?mes=${currentMonth}&ano=${currentYear}`);
        const data = await response.json();
        
        if (data.success) {
            if (data.parcelas.length === 0) {
                listEl.innerHTML = '<div class="empty-state">Nenhuma parcela este mês</div>';
            } else {
                listEl.innerHTML = data.parcelas.map(p => `
                    <div class="parcela-item ${p.pago ? 'paga' : ''}">
                        <div class="list-item-header">
                            <div class="list-item-title">${escapeHtml(p.descricao)}</div>
                            <span class="parcela-status ${p.pago ? 'paga' : 'pendente'}">
                                ${p.pago ? 'PAGA' : 'PENDENTE'}
                            </span>
                        </div>
                        <div style="margin:10px 0;">
                            <div style="font-size:18px; font-weight:bold; color:#d4af37;">
                                R$ ${formatNumber(p.valor)}
                            </div>
                            <div style="font-size:12px; color:#999; margin-top:5px;">
                                Parcela ${p.numero_parcela}/${p.parcelas_total} • Vencimento: ${formatDate(p.data_vencimento)}
                            </div>
                        </div>
                        ${!p.pago ? `<button class="btn-primary" style="width:100%;" onclick="pagarParcela(${p.id})">Marcar como Paga</button>` : ''}
                    </div>
                `).join('');
            }
        }
    } catch (error) {
        listEl.innerHTML = '<div class="error-message show">Erro ao carregar parcelas</div>';
    }
}

async function pagarParcela(id) {
    try {
        const response = await fetch(`${API_BASE}/parcelas.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const data = await response.json();
        
        if (data.success) {
            loadParcelas();
            loadDashboard();
        } else {
            alert('Erro ao marcar parcela como paga');
        }
    } catch (error) {
        alert('Erro de conexão');
    }
}

// Utilitários
function formatCurrency(value) {
    return 'R$ ' + formatNumber(value);
}

function formatNumber(value) {
    return parseFloat(value).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatDate(dateString) {
    const date = new Date(dateString + 'T00:00:00');
    return date.toLocaleDateString('pt-BR');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

