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
                    <td>${encomenda.status}</td>
                    <td>
                        ${encomenda.status === 'Enviada para Farmácia' ? 
                            `<button onclick="cancelarEncomenda(${encomenda.numero_encomenda})">Cancelar</button>` : ''}
                        ${encomenda.status === 'Enviada para o lar' ? 
                            `<button onclick="recebidaEncomenda(${encomenda.numero_encomenda})">Recebida</button>` : ''}
                    </td>`;
                tabelaEncomendas.appendChild(row);
            });
        } catch (error) {
            alert('Erro ao carregar encomendas. Verifique o console.');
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

    async function recebidaEncomenda(id) {
        try {
            const response = await fetch(`http://localhost:5000/api/encomendas/${id}/recebida`, { method: 'PUT' });

            if (response.ok) {
                alert('Encomenda recebida com sucesso!');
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
    window.cancelarEncomenda = cancelarEncomenda;
    window.recebidaEncomenda = recebidaEncomenda;
});
