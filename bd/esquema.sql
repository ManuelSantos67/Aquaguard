-- AquaGuard · Estrutura da base de dados (SQLite)
--
-- Quatro tabelas, uma para cada coisa que o site guarda:
--   cursos        → os cursos publicados pelas entidades formadoras
--   vagas         → as vagas de nadador-salvador publicadas pelos concessionários
--   candidaturas  → as candidaturas dos nadadores-salvadores a uma vaga
--   mensagens     → as mensagens enviadas pelo formulário de Contactos
--
-- Cada linha de uma tabela é um registo (um curso, uma vaga, uma candidatura, uma mensagem).
-- Relação: uma vaga pode ter muitas candidaturas; cada candidatura é de uma só vaga (1:N).

-- Apagar primeiro as candidaturas, porque dependem das vagas
DROP TABLE IF EXISTS candidaturas;
DROP TABLE IF EXISTS cursos;
DROP TABLE IF EXISTS vagas;
DROP TABLE IF EXISTS mensagens;

CREATE TABLE cursos (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,  -- número único de cada curso, gerado sozinho
  nome      TEXT    NOT NULL,
  categoria TEXT    NOT NULL,                   -- Nadador-Salvador, Meios ou DAE (usada nos filtros)
  entidade  TEXT    NOT NULL,
  duracao   INTEGER NOT NULL,                   -- em horas
  preco     INTEGER NOT NULL,                   -- em euros
  local     TEXT    NOT NULL,
  data      TEXT    NOT NULL,                   -- próxima turma, no formato "2027-01-12"
  descricao TEXT                                -- pode ficar vazia
);

CREATE TABLE vagas (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  local          TEXT    NOT NULL,              -- nome da praia ou da piscina
  tipo           TEXT    NOT NULL,              -- Praia marítima, Praia fluvial ou Piscina
  concessionario TEXT    NOT NULL,
  concelho       TEXT    NOT NULL,
  regiao         TEXT    NOT NULL,              -- Norte, Centro, Lisboa e Vale do Tejo, Alentejo, Algarve, Açores ou Madeira
  num_vagas      INTEGER NOT NULL,
  inicio         TEXT    NOT NULL,              -- início da época, formato "2027-06-15"
  fim            TEXT    NOT NULL,              -- fim da época
  descricao      TEXT
);

CREATE TABLE candidaturas (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  vaga_id   INTEGER NOT NULL REFERENCES vagas(id),   -- chave estrangeira: o id da vaga a que se candidata
  nome      TEXT    NOT NULL,
  email     TEXT    NOT NULL,
  mensagem  TEXT,                                    -- pode ficar vazia
  criado_em TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE mensagens (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  nome      TEXT NOT NULL,
  email     TEXT NOT NULL,
  assunto   TEXT NOT NULL,
  mensagem  TEXT NOT NULL,
  criado_em TEXT NOT NULL DEFAULT (datetime('now'))  -- data e hora de envio, preenchida sozinha
);
