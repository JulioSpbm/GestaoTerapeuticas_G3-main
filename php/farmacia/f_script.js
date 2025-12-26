document.addEventListener('DOMContentLoaded', async () => {
    const tabelaEncomendas = document.querySelector('#tabela-encomendas tbody');

    async function carregarEncomendas() {
        try {
            const statusResponse = await fetch('http://localhost:5000/api/status');
            const statusList = await statusResponse.json();

            const encomendasResponse = await fetch('http://localhost:5000/api/encomendas');
            const encomendas = await encomendasResponse.json();

            tabelaEncomendas.innerHTML = '';
            encomendas.forEach(encomenda => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${encomenda.numero_encomenda || 'N/A'}</td>
                    <td>${encomenda.data_encomenda || 'N/A'}</td>
                    <td>${encomenda.nome_lar || 'N/A'}</td>
                    <td>${encomenda.nome_utente || 'N/A'}</td>
                    <td>${encomenda.nif_utente || 'N/A'}</td>
                    <td>${encomenda.nome_medicamento || 'N/A'}</td>
                    <td>${encomenda.quantidade}</td>
                    <td>${encomenda.preco_total.toFixed(2)}€</td>
                    <td>
                        <select onchange="alterarEstado(${encomenda.numero_encomenda}, this.value)">
                            ${statusList.map(status => `
                                <option value="${status.descricao}" 
                                    ${status.descricao === encomenda.status ? 'selected' : ''}>
                                    ${status.descricao}
                                </option>`).join('')}
                        </select>
                    </td>
                    <td>
                        ${encomenda.status === 'Enviada para Farmácia' ? 
                            `<button onclick="cancelarEncomenda(${encomenda.numero_encomenda})">Cancelar</button>` : ''}
                        <button onclick="verFatura(${encomenda.numero_encomenda})">Ver Fatura</button>
                    </td>`;
                tabelaEncomendas.appendChild(row);
            });
        } catch (error) {
            alert('Erro ao carregar encomendas. Verifique o console.');
        }
    } 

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

    async function alterarEstado(id, novoEstado) {
        if (!id || !novoEstado) {
            alert('ID ou estado inválido.');
            return;
        }
        try {
            const response = await fetch(`http://localhost:5000/api/encomendas/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ novoEstado }),
            });
    
            const result = await response.json();
    
            if (response.ok) {
                alert('Estado atualizado com sucesso!');
                location.reload();
            } else {
                alert(`Erro: ${result.error}`);
            }
        } catch (error) {
            alert('Erro ao atualizar estado. Verifique o console.');
        }
    }
    

    async function cancelarEncomenda(id) {
        try {
            const response = await fetch(`http://localhost:5000/api/encomendas/${id}/cancelar`, { method: 'PUT' });

            if (response.ok) {
                alert('Encomenda cancelada com sucesso!');
                location.reload();
            } else {
                const error = await response.json();
                alert(`Erro: ${error.error}`);
            }
        } catch (error) {
            console.error('Erro ao cancelar encomenda:', error);
        }
    }

    await carregarEncomendas();

    window.verFatura = verFatura;
    window.alterarEstado = alterarEstado;
    window.cancelarEncomenda = cancelarEncomenda;
});
