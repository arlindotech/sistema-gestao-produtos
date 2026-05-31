// ==================== SISTEMA DE GESTÃO DE PRODUTOS ====================
// Desenvolvido por: Ardiles Amando Diogo
// Email: adiogo5@isced.ac.mz
// Versão: 2.0

// ==================== CONFIGURAÇÕES GLOBAIS ====================
const CONFIG = {
    PESQUISA_DELAY: 500,
    ALERT_DURATION: 5000,
    API: {
        BUSCAR_PRODUTOS: 'php/buscar_produtos.php',
        LISTAR_PRODUTOS: 'php/listar_produtos.php'
    }
};

// ==================== UTILITÁRIOS ====================
const Utils = {
    // Formatar preço
    formatarPreco: (valor) => {
        if (!valor) return '0,00';
        let num = parseFloat(valor.toString().replace(',', '.'));
        if (isNaN(num)) return '0,00';
        return num.toFixed(2).replace('.', ',');
    },

    // Validar email
    validarEmail: (email) => {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    // Mostrar erro no campo
    mostrarErro: (campo, mensagem) => {
        campo.classList.add('is-invalid');
        campo.classList.remove('is-valid');
        const feedback = campo.nextElementSibling;
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = mensagem;
        }
    },

    // Mostrar sucesso no campo
    mostrarSucesso: (campo) => {
        campo.classList.remove('is-invalid');
        campo.classList.add('is-valid');
    },

    // Scroll até o primeiro erro
    scrollToError: () => {
        const primeiroErro = document.querySelector('.is-invalid');
        if (primeiroErro) {
            primeiroErro.scrollIntoView({ behavior: 'smooth', block: 'center' });
            primeiroErro.focus();
        }
    },

    // Mostrar toast notification
    mostrarToast: (mensagem, tipo = 'success') => {
        const toastEl = document.getElementById('liveToast');
        if (!toastEl) return;

        const toastBody = document.getElementById('toastMessage');
        const toastHeader = toastEl.querySelector('.toast-header');

        const cores = {
            success: { bg: '#d4edda', color: '#155724' },
            error: { bg: '#f8d7da', color: '#721c24' },
            warning: { bg: '#fff3cd', color: '#856404' }
        };

        const cor = cores[tipo] || cores.success;
        toastHeader.style.backgroundColor = cor.bg;
        toastHeader.style.color = cor.color;
        toastBody.textContent = mensagem;

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    },

    // Auto-fechar alerts
    autoFecharAlerts: () => {
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                const btn = alert.querySelector('.btn-close');
                if (btn) btn.click();
            }, CONFIG.ALERT_DURATION);
        });
    }
};

//  MÁSCARAS
const Masks = {
    preco: {
        aplicar: (input) => {
            let valor = input.value.replace(/[^\d,]/g, '');
            let partes = valor.split(',');
            if (partes.length > 2) valor = partes[0] + ',' + partes.slice(1).join('');
            if (partes.length === 2 && partes[1].length > 2) {
                valor = partes[0] + ',' + partes[1].substring(0, 2);
            }
            input.value = valor;
        },
        formatar: (input) => {
            let valor = input.value.replace(/\./g, '').replace(',', '.');
            if (!isNaN(parseFloat(valor)) && valor !== '') {
                input.value = parseFloat(valor).toFixed(2).replace('.', ',');
            } else if (input.value === '') {
                input.value = '';
            } else {
                input.value = '0,00';
            }
        }
    }
};

//  VALIDAÇÕES 
const Validacoes = {
    produto: {
        nome: (nome) => nome.value && nome.value.trim().length >= 3,
        preco: (preco) => {
            const valor = parseFloat(preco.value.replace(/\./g, '').replace(',', '.'));
            return !isNaN(valor) && valor > 0;
        },
        quantidade: (quantidade) => {
            const valor = parseInt(quantidade.value);
            return !isNaN(valor) && valor >= 0;
        }
    },
    registro: {
        senhas: (senha, confirmar) => senha.value === confirmar.value,
        tamanhoSenha: (senha) => senha.value.length >= 6
    }
};

//  FORMULÁRIOS 
const Formularios = {
    initProduto: () => {
        const form = document.getElementById('formProduto');
        if (!form) return;

        // Máscara de preço
        const precoInput = document.getElementById('preco');
        if (precoInput) {
            precoInput.addEventListener('input', () => Masks.preco.aplicar(precoInput));
            precoInput.addEventListener('blur', () => Masks.preco.formatar(precoInput));
        }

        // Validação ao enviar
        form.addEventListener('submit', (e) => {
            const nome = document.getElementById('nome');
            const preco = document.getElementById('preco');
            const quantidade = document.getElementById('quantidade');
            let valid = true;

            if (!Validacoes.produto.nome(nome)) {
                Utils.mostrarErro(nome, '⚠️ Nome deve ter pelo menos 3 caracteres');
                valid = false;
            } else {
                Utils.mostrarSucesso(nome);
            }

            if (!Validacoes.produto.preco(preco)) {
                Utils.mostrarErro(preco, '⚠️ Digite um preço válido (ex: 99,90)');
                valid = false;
            } else {
                Utils.mostrarSucesso(preco);
            }

            if (!Validacoes.produto.quantidade(quantidade)) {
                Utils.mostrarErro(quantidade, '⚠️ Quantidade deve ser maior ou igual a zero');
                valid = false;
            } else {
                Utils.mostrarSucesso(quantidade);
            }

            if (!valid) {
                e.preventDefault();
                Utils.scrollToError();
            }
        });

        // Limpar validação ao digitar
        const campos = ['nome', 'preco', 'quantidade'];
        campos.forEach(campo => {
            const el = document.getElementById(campo);
            if (el) {
                el.addEventListener('input', () => el.classList.remove('is-invalid', 'is-valid'));
            }
        });
    },

    initRegistro: () => {
        const form = document.getElementById('formRegistro');
        if (!form) return;

        const senha = document.getElementById('senha');
        const confirmar = document.getElementById('confirmar_senha');

        if (confirmar) {
            confirmar.addEventListener('input', () => {
                if (senha.value !== confirmar.value) {
                    confirmar.setCustomValidity('As senhas não coincidem');
                    confirmar.classList.add('is-invalid');
                } else {
                    confirmar.setCustomValidity('');
                    confirmar.classList.remove('is-invalid');
                    confirmar.classList.add('is-valid');
                }
            });
        }

        form.addEventListener('submit', (e) => {
            if (senha && confirmar && senha.value !== confirmar.value) {
                alert('⚠️ As senhas não coincidem!');
                e.preventDefault();
            }
            if (senha && senha.value.length < 6) {
                alert('⚠️ A senha deve ter pelo menos 6 caracteres!');
                e.preventDefault();
            }
        });
    }
};

//  PESQUISA DINÂMICA 
let timeoutIdPesquisa;

const Pesquisa = {
    buscar: () => {
        const termo = document.getElementById('pesquisaInput');
        const tabela = document.getElementById('tabelaProdutos');
        if (!termo || !tabela) return;

        const termoValor = termo.value.trim();

        // Loading
        tabela.innerHTML = `
            <thead class="table-dark">
                <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço (MZN)</th><th>Quantidade</th><th>Ações</th></tr>
            </thead>
            <tbody>
                <tr><td colspan="6" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="mt-2 text-muted">Buscando produtos...</p>
                </td>
                </tr>
            </tbody>
        `;

        fetch(`${CONFIG.API.BUSCAR_PRODUTOS}?termo=${encodeURIComponent(termoValor)}`)
            .then(response => {
                if (!response.ok) throw new Error('Erro na requisição');
                return response.text();
            })
            .then(data => tabela.innerHTML = data)
            .catch(error => {
                console.error('Erro na pesquisa:', error);
                tabela.innerHTML = `
                    <thead class="table-dark">
                        <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Quantidade</th><th>Ações</th></tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="6" class="text-center text-danger py-5">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                            <strong>Erro ao buscar produtos</strong><br>
                            <small>Tente novamente mais tarde</small>
                         </td>
                        </tr>
                    </tbody>
                `;
            });
    },

    comDelay: () => {
        clearTimeout(timeoutIdPesquisa);
        timeoutIdPesquisa = setTimeout(() => Pesquisa.buscar(), CONFIG.PESQUISA_DELAY);
    },

    limpar: () => {
        const input = document.getElementById('pesquisaInput');
        if (input) {
            input.value = '';
            Pesquisa.buscar();
        }
    },

    recarregar: () => {
        if (typeof carregarProdutos === 'function') {
            carregarProdutos();
        } else {
            location.reload();
        }
    }
};

//  EXCLUSÃO CONFIRMADA 
const Exclusao = {
    init: () => {
        document.body.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-excluir, a[href*="excluir_produto.php"]');
            if (btn) {
                e.preventDefault();
                const href = btn.getAttribute('href');
                if (confirm('⚠️ Tem certeza que deseja excluir este produto?\n\nEsta ação NÃO pode ser desfeita!')) {
                    window.location.href = href;
                }
            }
        });
    }
};

//  CARREGAR PRODUTOS 
const Produtos = {
    carregar: () => {
        const tabela = document.getElementById('tabelaProdutos');
        if (!tabela) return;

        fetch(CONFIG.API.LISTAR_PRODUTOS)
            .then(response => response.text())
            .then(data => tabela.innerHTML = data)
            .catch(error => console.error('Erro ao carregar:', error));
    }
};

//  INICIALIZAÇÃO 
document.addEventListener('DOMContentLoaded', () => {
    // Máscara de preço (fallback)
    const campoPreco = document.getElementById('preco');
    if (campoPreco) {
        campoPreco.addEventListener('input', () => Masks.preco.aplicar(campoPreco));
        campoPreco.addEventListener('blur', () => Masks.preco.formatar(campoPreco));
    }

    // Inicializar formulários
    Formularios.initProduto();
    Formularios.initRegistro();

    // Inicializar exclusão
    Exclusao.init();

    // Auto-fechar alerts
    Utils.autoFecharAlerts();

    // Limpar validação ao digitar
    document.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('input', function () {
            this.classList.remove('is-invalid', 'is-valid');
        });
    });

    // Carregar produtos se estiver na página correta
    if (document.getElementById('tabelaProdutos')) {
        Produtos.carregar();
    }
});

//  EXPORTAÇÃO GLOBAL 
// Para uso em HTML (onclick, etc.)
window.buscarProdutos = Pesquisa.buscar;
window.pesquisarComDelay = Pesquisa.comDelay;
window.limparPesquisa = Pesquisa.limpar;
window.recarregarProdutos = Pesquisa.recarregar;
window.mostrarErro = Utils.mostrarErro;
window.mostrarSucesso = Utils.mostrarSucesso;
window.mostrarToast = Utils.mostrarToast;
window.formatarPreco = Utils.formatarPreco;
window.validarEmail = Utils.validarEmail;
window.carregarProdutos = Produtos.carregar;

// FUNÇÕES ADICIONAIS 
// Validar formulário de edição (se necessário)
window.validarFormularioEdicao = (event) => {
    if (event) event.preventDefault();

    const nome = document.getElementById('nome');
    const preco = document.getElementById('preco');
    const quantidade = document.getElementById('quantidade');
    let valid = true;

    if (nome && nome.value.trim().length < 3) {
        Utils.mostrarErro(nome, '⚠️ Nome deve ter pelo menos 3 caracteres');
        valid = false;
    }

    if (preco) {
        const valor = parseFloat(preco.value.replace(/\./g, '').replace(',', '.'));
        if (isNaN(valor) || valor <= 0) {
            Utils.mostrarErro(preco, '⚠️ Digite um preço válido');
            valid = false;
        }
    }

    if (quantidade) {
        const valor = parseInt(quantidade.value);
        if (isNaN(valor) || valor < 0) {
            Utils.mostrarErro(quantidade, '⚠️ Quantidade deve ser válida');
            valid = false;
        }
    }

    return valid;
};