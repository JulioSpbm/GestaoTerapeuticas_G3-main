// Importar dependências
const express = require('express');
const cors = require('cors');
const mysql = require('mysql2/promise');
const bodyParser = require('body-parser');

// Configurar a aplicação
const app = express();
const PORT = 5000;

app.use(cors());
app.use(bodyParser.json());

// Configuração da base de dados
const db = mysql.createPool({
  host: 'ctesp.dei.isep.ipp.pt', 
  user: '2024_DSOS_Grupo3',       
  password: 'VWwrwe324!',     
  database: '2024_DSOS_Grupo3'
});

// Testar conexão com a base de dados
db.getConnection()
  .then(() => console.log('Conexão com a base de dados estabelecida!'))
  .catch((err) => {
    console.error('Erro ao conectar com a base de dados:', err);
    process.exit(1);
  });

// endpoints

// 1. Listar todas as encomendas (GET /api/encomendas)
app.get('/api/encomendas', async (req, res) => {
  try {
    const [rows] = await db.execute(
      `SELECT 
        e.id_encomenda AS numero_encomenda,
        DATE_FORMAT(e.data_encomenda, '%d-%m-%Y') AS data_encomenda,
        l.nome AS nome_lar,
        u.nome AS nome_utente,
        u.nif AS nif_utente,
        m.nome AS nome_medicamento,
        d.quantidade,
        (d.quantidade * m.preco) AS preco_total,
        s.descricao AS status
      FROM tab_encomenda e
      JOIN tab_lar l ON e.id_lar = l.id_lar
      JOIN tab_utente u ON e.id_utente = u.id_utente
      JOIN tab_status s ON e.id_status = s.id_status
      JOIN tab_detalhe_encomenda d ON e.id_encomenda = d.id_encomenda
      JOIN tab_medicamento m ON d.id_medicamento = m.id_medicamento
      ORDER BY e.id_encomenda`
    );

    res.json(rows);
  } catch (error) {
    console.error('Erro ao buscar encomendas:', error);
    res.status(500).json({ error: 'Erro ao buscar encomendas' });
  }
});

// 2. Atualizar o estado de uma encomenda (PUT /api/encomendas/:id)
app.put('/api/encomendas/:id', async (req, res) => {
  const { id } = req.params;
  const { novoEstado } = req.body;

  console.log('ID da Encomenda:', id);
  console.log('Novo Estado:', novoEstado);

  try {
    const [statusRow] = await db.execute(
      'SELECT id_status FROM tab_status WHERE descricao = ?',
      [novoEstado]
    );

    console.log('Resultado da consulta ao status:', statusRow);

    if (statusRow.length === 0) {
      console.error('Estado inválido:', novoEstado);
      return res.status(400).json({ error: 'Estado inválido' });
    }

    const id_status = statusRow[0].id_status;
    console.log('ID do Status:', id_status);

    const [result] = await db.execute(
      'UPDATE tab_encomenda SET id_status = ? WHERE id_encomenda = ?',
      [id_status, id]
    );

    console.log('Resultado da atualização:', result);

    if (result.affectedRows === 0) {
      console.error('Encomenda não encontrada:', id);
      return res.status(400).json({ error: 'Encomenda não encontrada.' });
    }

    res.json({ message: 'Estado atualizado com sucesso' });
  } catch (error) {
    console.error('Erro ao atualizar estado da encomenda:', error);
    res.status(500).json({ error: 'Erro ao atualizar estado da encomenda' });
  }
});


// 3. Cancelar encomenda (PUT /api/encomendas/:id/cancelar)
app.put('/api/encomendas/:id/cancelar', async (req, res) => {
  const { id } = req.params;
  try {
    const [rows] = await db.execute('SELECT id_status FROM tab_encomenda WHERE id_encomenda = ?', [id]);
    if (rows.length === 0) {
      return res.status(404).json({ error: 'Encomenda não encontrada' });
    }
    const id_status = rows[0].id_status;
    if (id_status !== 1) {
      return res.status(400).json({ error: 'A encomenda só pode ser cancelada se estiver "Enviada para Farmácia"' });
    }

    await db.execute('UPDATE tab_encomenda SET id_status = 5 WHERE id_encomenda = ?', [id]);
    res.json({ message: 'Encomenda cancelada com sucesso' });
  } catch (error) {
    console.error('Erro ao cancelar encomenda:', error);
    res.status(500).json({ error: 'Erro ao cancelar encomenda' });
  }
});

// 4. Detalhes de uma encomenda específica (GET /api/encomendas/:id)
app.get('/api/encomendas/:id', async (req, res) => {
  const { id } = req.params;

  try {
    const [encomenda] = await db.execute(
      `
      SELECT e.id_encomenda, e.data_encomenda, s.descricao AS status
      FROM tab_encomenda e
      JOIN tab_status s ON e.id_status = s.id_status
      WHERE e.id_encomenda = ?
      `,
      [id]
    );

    if (encomenda.length === 0) {
      return res.status(404).json({ error: 'Encomenda não encontrada.' });
    }

    const [detalhes] = await db.execute(
      `
      SELECT d.id_medicamento, d.quantidade
      FROM tab_detalhe_encomenda d
      WHERE d.id_encomenda = ?
      `,
      [id]
    );

    res.json({ encomenda: encomenda[0], detalhes });
  } catch (error) {
    console.error('Erro ao buscar detalhes da encomenda:', error);
    res.status(500).json({ error: 'Erro ao buscar detalhes da encomenda' });
  }
});

// 5. Histórico de encomendas (GET /api/historico)
app.get('/api/historico', async (req, res) => {
  const { tipo, id, inicio, fim } = req.query;

  let query = `
    SELECT 
      e.id_encomenda AS numero_encomenda,
      l.nome AS nome_lar,
      u.nome AS nome_utente,
      u.nif AS nif_utente,
      m.nome AS nome_medicamento,
      d.quantidade,
      (d.quantidade * m.preco) AS preco_total,
      s.descricao AS status,
      DATE_FORMAT(e.data_encomenda, '%d-%m-%Y') AS data_encomenda
    FROM tab_encomenda e
    JOIN tab_lar l ON e.id_lar = l.id_lar
    JOIN tab_utente u ON e.id_utente = u.id_utente
    JOIN tab_status s ON e.id_status = s.id_status
    JOIN tab_detalhe_encomenda d ON e.id_encomenda = d.id_encomenda
    JOIN tab_medicamento m ON d.id_medicamento = m.id_medicamento
  `;

  const conditions = [];
  const values = [];

  // Filtros específicos por tipo
  if (tipo === 'lar') {
    conditions.push(`e.id_lar = ?`);
    values.push(id);
  } else if (tipo === 'utente') {
    conditions.push(`e.id_utente = ?`);
    values.push(id);
  } else if (tipo === 'medicamento') {
    conditions.push(`d.id_medicamento = ?`);
    values.push(id);
  }

  // Filtros opcionais de data
  if (inicio) {
    conditions.push(`e.data_encomenda >= ?`);
    values.push(inicio);
  }
  if (fim) {
    conditions.push(`e.data_encomenda <= ?`);
    values.push(fim);
  }

  // Adiciona as condições à query
  if (conditions.length > 0) {
    query += ` WHERE ${conditions.join(' AND ')}`;
  }

  query += ' ORDER BY e.data_encomenda DESC';

  try {
    const [rows] = await db.execute(query, values);
    res.json(rows);
  } catch (error) {
    console.error('Erro ao buscar histórico:', error.message);
    res.status(500).json({ error: 'Erro ao buscar histórico', details: error.message });
  }
});

// 6. Detalhes da fatura (GET /api/fatura/:id_encomenda)
app.get('/api/fatura/:id_encomenda', async (req, res) => {
  const { id_encomenda } = req.params;
  try {
    const [rows] = await db.execute(
      `SELECT 
        f.id_fatura AS numero_fatura, 
        f.id_encomenda AS numero_encomenda, 
        DATE_FORMAT(e.data_encomenda, '%d-%m-%Y') AS data_encomenda,
        f.quantidade, 
        f.preco_total,
        u.nome AS nome_utente, 
        u.nif AS nif_utente,
        l.nome AS nome_lar, 
        m.nome AS nome_medicamento
      FROM tab_fatura f
      JOIN tab_encomenda e ON f.id_encomenda = e.id_encomenda
      JOIN tab_utente u ON f.id_utente = u.id_utente
      JOIN tab_lar l ON f.id_lar = l.id_lar
      JOIN tab_medicamento m ON f.id_medicamento = m.id_medicamento
      WHERE f.id_encomenda = ?`,
      [id_encomenda]
    );

    if (rows.length === 0) {
      return res.status(404).json({ error: 'Fatura não encontrada.' });
    }
    res.json(rows[0]);
  } catch (error) {
    console.error('Erro ao buscar fatura:', error);
    res.status(500).json({ error: 'Erro ao buscar fatura.' });
  }
});

// 7. Listar todos os utentes (GET /api/utentes)
app.get('/api/utentes', async (req, res) => {
  try {
    const [rows] = await db.execute(
      `SELECT DISTINCT u.id_utente, u.nome, u.nif
       FROM tab_utente u
       JOIN tab_encomenda e ON u.id_utente = e.id_utente`
    );
    
    const formattedRows = rows.map(row => ({
      ...row,
      nomeNif: `${row.nome} - ${row.nif}`
    }));

    res.json(formattedRows);
  } catch (error) {
    console.error('Erro ao buscar utentes:', error);
    res.status(500).json({ error: 'Erro ao buscar utentes' });
  }
});

// 8. Listar todos os lares (GET /api/lares)
app.get('/api/lares', async (req, res) => {
  try {
    const [rows] = await db.execute(
      `SELECT DISTINCT l.id_lar, l.nome
       FROM tab_lar l
       JOIN tab_encomenda e ON l.id_lar = e.id_lar`
    );
    res.json(rows);
  } catch (error) {
    console.error('Erro ao buscar lares:', error);
    res.status(500).json({ error: 'Erro ao buscar lares' });
  }
});

// 9. Listar todos os medicamentos (GET /api/medicamentos)
app.get('/api/medicamentos', async (req, res) => {
  try {
    const [rows] = await db.execute(
      `SELECT DISTINCT m.id_medicamento, m.nome
       FROM tab_medicamento m
       JOIN tab_detalhe_encomenda d ON m.id_medicamento = d.id_medicamento
       JOIN tab_encomenda e ON d.id_encomenda = e.id_encomenda`
    );
    res.json(rows);
  } catch (error) {
    console.error('Erro ao buscar medicamentos:', error);
    res.status(500).json({ error: 'Erro ao buscar medicamentos' });
  }
});

// 10. Listar todos os status (GET /api/status)
app.get('/api/status', async (req, res) => {
  try {
    const [rows] = await db.execute('SELECT id_status, descricao FROM tab_status');
    res.json(rows);
  } catch (error) {
    console.error('Erro ao buscar status:', error);
    res.status(500).json({ error: 'Erro ao buscar status' });
  }
});

// 11. Recebida a encomenda (PUT /api/encomendas/:id/recebida)
app.put('/api/encomendas/:id/recebida', async (req, res) => {
  const { id } = req.params;
  try {
    const [rows] = await db.execute('SELECT id_status FROM tab_encomenda WHERE id_encomenda = ?', [id]);
    if (rows.length === 0) {
      return res.status(404).json({ error: 'Encomenda não encontrada' });
    }
    const id_status = rows[0].id_status;
    if (id_status !== 3) {
      return res.status(400).json({ error: 'A encomenda só pode ser colocada como recebida se estiver "Enviada para o lar"' });
    }

    await db.execute('UPDATE tab_encomenda SET id_status = 4 WHERE id_encomenda = ?', [id]);
    res.json({ message: 'Encomenda recebida com sucesso' });
  } catch (error) {
    console.error('Erro ao receber encomenda:', error);
    res.status(500).json({ error: 'Erro ao receber encomenda' });
  }
});

// Iniciar o servidor
app.listen(PORT, () => {
  console.log(`Servidor rodando em http://localhost:${PORT}`);
});
