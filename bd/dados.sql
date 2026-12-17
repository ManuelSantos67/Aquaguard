-- AquaGuard · Dados iniciais (exemplos, apenas ilustrativos)
-- Os nomes das entidades e dos concessionários são inventados; os locais são reais.

INSERT INTO cursos (nome, categoria, entidade, duracao, preco, local, data) VALUES
  ('Nadador-Salvador',                              'Nadador-Salvador', 'Academia Mar Seguro',           60, 350, 'Cascais',          '2027-01-12'),
  ('Nadador-Salvador Coordenador',                  'Nadador-Salvador', 'Centro Atlântico de Formação',   8,  60, 'Peniche',          '2027-01-23'),
  ('Nadador-Salvador Formador',                     'Nadador-Salvador', 'Academia Mar Seguro',           40, 280, 'Cascais',          '2027-02-08'),
  ('Suporte Básico de Vida e DAE',                  'DAE',              'Escola de Salvamento do Sul',   16,  90, 'Faro',             '2027-02-20'),
  ('Operador de Mota de Salvamento Marítimo (MSM)', 'Meios',            'Associação Onda Viva',          50, 300, 'Figueira da Foz',  '2027-03-08'),
  ('Operador de Moto 4x4',                          'Meios',            'Instituto Norte Azul',          12,  75, 'Viana do Castelo', '2027-03-20');

INSERT INTO vagas (local, tipo, concessionario, concelho, regiao, num_vagas, inicio, fim) VALUES
  ('Costa da Caparica',      'Praia marítima', 'Concessão Mar de Prata',        'Almada',      'Lisboa e Vale do Tejo', 4, '2027-06-15', '2027-09-15'),
  ('Praia do Guincho',       'Praia marítima', 'Apoio de Praia Sol Nascente',   'Cascais',     'Lisboa e Vale do Tejo', 2, '2027-07-01', '2027-08-31'),
  ('Praia Dona Ana',         'Praia marítima', 'Concessionário Costa Branca',   'Lagos',       'Algarve',               3, '2027-05-15', '2027-09-30'),
  ('Praia da Rocha',         'Praia marítima', 'Praia Bar Maré Viva',           'Portimão',    'Algarve',               5, '2027-05-15', '2027-09-30'),
  ('Praia Fluvial de Loriga', 'Praia fluvial', 'Associação Ribeira Viva',       'Seia',        'Centro',                1, '2027-07-01', '2027-08-31'),
  ('Piscinas Municipais',    'Piscina',        'Clube Aquático Lezíria',        'Santarém',    'Lisboa e Vale do Tejo', 2, '2027-06-01', '2027-09-15');

-- Duas candidaturas de exemplo: vaga_id diz a que vaga pertence cada uma (1 = Costa da Caparica)
INSERT INTO candidaturas (vaga_id, nome, email, mensagem) VALUES
  (1, 'Rita Exemplo',  'rita@exemplo.pt',  'Tenho o curso de nadador-salvador e 2 épocas de experiência.'),
  (1, 'Pedro Exemplo', 'pedro@exemplo.pt', NULL);
