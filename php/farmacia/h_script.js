document.addEventListener('DOMContentLoaded', async () => {
    const tabelaHistorico = document.querySelector('#tabela-historico tbody');
    const formHistorico = document.querySelector('#form-historico');
    const tipoSelect = document.querySelector('#tipo');
    const idSelect = document.querySelector('#id');

    async function carregarOpcoes(tipo) {
        idSelect.innerHTML = '';
        const defaultOption = document.createElement('option');
        defaultOption.textContent = 'Selecione...';
        idSelect.appendChild(defaultOption);

        let url;
    
        switch (tipo) {
            case 'utente':
                url = 'http://localhost:5000/api/utentes';
                break;
            case 'lar':
                url = 'http://localhost:5000/api/lares';
                break;
            case 'medicamento':
                url = 'http://localhost:5000/api/medicamentos';
                break;
            default:
                console.error('Tipo inválido selecionado:', tipo);
                return;
        }
    
        try {
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`Erro ao buscar dados: ${response.status} ${response.statusText}`);
            }
    
            const data = await response.json();
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id_utente || item.id_lar || item.id_medicamento;
                option.textContent = item.nomeNif || item.nome || item.descricao || 'Sem nome';
                idSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Erro ao carregar opções:', error);
            alert(`Erro ao carregar opções para ${tipo}: ${error.message}`);
        }
    }    

    tipoSelect.addEventListener('change', () => {
        carregarOpcoes(tipoSelect.value);
    });

    await carregarOpcoes(tipoSelect.value);

    async function carregarHistorico(tipo, id, inicio, fim) {
        try {
            const url = `http://localhost:5000/api/historico?tipo=${tipo}&id=${id}&inicio=${inicio}&fim=${fim}`;
            const response = await fetch(url);
            const historico = await response.json();
    
            tabelaHistorico.innerHTML = '';
            if (!historico.length) {
                alert('Nenhum histórico encontrado.');
                return;
            }
    
            historico.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.numero_encomenda || 'N/A'}</td>
                    <td>${item.data_encomenda || 'N/A'}</td>
                    <td>${item.nome_lar || 'N/A'}</td>
                    <td>${item.nome_utente || 'N/A'}</td>
                    <td>${item.nif_utente || 'N/A'}</td>
                    <td>${item.nome_medicamento || 'N/A'}</td>
                    <td>${item.quantidade}</td>
                    <td>${item.preco_total.toFixed(2)}€</td>
                    <td>${item.status || 'N/A'}</td>
                    <td>
                        <button onclick="verFatura(${item.numero_encomenda})">Ver Fatura</button>
                    </td>`;
                tabelaHistorico.appendChild(row);
            });
        } catch (error) {
            console.error('Erro ao buscar histórico:', error);
            alert('Erro ao carregar histórico. Verifique o console.');
        }
    }    

    formHistorico.addEventListener('submit', async (event) => {
        event.preventDefault();

        const tipo = tipoSelect.value;
        const id = idSelect.value;
        const inicio = document.querySelector('#inicio').value;
        const fim = document.querySelector('#fim').value;

        if (!id) {
            alert("Por favor, selecione um ID válido.");
            return;
        }

        await carregarHistorico(tipo, id, inicio, fim);
    });

    async function verFatura(id_encomenda) {
        try {
            const response = await fetch(`http://localhost:5000/api/fatura/${id_encomenda}`);
            const fatura = await response.json();

            if (!fatura) {
                alert('Fatura não encontrada!');
                return;
            }

            alert(`Nº de Fatura: ${fatura.numero_fatura}\nNº de Encomenda: ${fatura.numero_encomenda}\nData de Encomenda: ${fatura.data_encomenda}\nNome do Lar: ${fatura.nome_lar}\nNome do Utente: ${fatura.nome_utente}\nNIF do Utente: ${fatura.nif_utente}\nMedicamento: ${fatura.nome_medicamento}\nQuantidade: ${fatura.quantidade}\nTotal: ${fatura.preco_total.toFixed(2)}€`);
        } catch (error) {
            console.error('Erro ao buscar fatura:', error);
            alert('Erro ao exibir fatura. Verifique o console.');
        }
    }

    window.verFatura = verFatura;
});
