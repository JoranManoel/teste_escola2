# Sistema de Avaliação da Educação Profissional

## Avaliação Prática de Desenvolvimento Back-end com PHP e MySQL

---

## ORIENTAÇÕES GERAIS

* É proibido o uso de internet durante a execução da prova.
* Utilize apenas os recursos disponibilizados pelo avaliador.
* O sistema deverá ser desenvolvido utilizando PHP e MySQL.
* O front-end será fornecido pelo avaliador.

---

## CONTEXTUALIZAÇÃO

A Escola Técnica Futuro Digital está ampliando seus processos de digitalização e identificou a necessidade de melhorar o controle dos estudantes matriculados na instituição.

Atualmente, as informações dos estudantes são armazenadas em planilhas eletrônicas, dificultando a consulta, atualização e organização dos dados. Esse cenário tem gerado retrabalho para a secretaria e aumentado o tempo necessário para localizar informações acadêmicas.

Com o objetivo de otimizar esse processo, a escola contratou uma empresa de desenvolvimento de software para criar um sistema web de gerenciamento de estudantes. A interface do sistema já foi desenvolvida e validada pela equipe responsável pelo projeto.

Como desenvolvedor(a) da equipe, sua responsabilidade será implementar o back-end da aplicação, criando o banco de dados e desenvolvendo as funcionalidades necessárias para realizar as operações de cadastro, consulta, atualização e exclusão dos registros dos estudantes, conforme o modelo de dados disponibilizado pelo cliente.

---

## DIAGRAMA DE ENTIDADE E RELACIONAMENTO (DER)

### ALUNO

| Campo     | Tipo         |
| --------- | ------------ |
| id_aluno  | PK INT       |
| matricula | VARCHAR(20)  |
| nome      | VARCHAR(100) |
| curso     | VARCHAR(50)  |
| turma     | VARCHAR(20)  |
| email     | VARCHAR(100) |

---

## CRITÉRIOS DE AVALIAÇÃO

| Critério       |      Pontuação |
| -------------- | -------------: |
| Banco de Dados |      25 pontos |
| CRUD Completo  |      60 pontos |
| Organização    |      15 pontos |
| **Total**      | **100 pontos** |

---

## ENTREGAS

1. **banco.sql**
2. **conexao.php**
3. **listar.php** *(já existe uma parte implementada)*
4. **salvar.php**
5. **excluir.php**
6. **atualizar.php**
7. **editar.php** *(já existe uma parte implementada)*

---

## OBSERVAÇÕES

* O banco de dados deverá ser criado com base no DER fornecido.
* O estudante deverá implementar as operações de cadastro, consulta, atualização e exclusão utilizando PHP e MySQL.
* Os arquivos fornecidos pelo avaliador poderão ser complementados, mas sua estrutura principal deverá ser mantida.
* Mesmo que alguma funcionalidade não seja concluída, mantenha a navegação entre as páginas implementadas.

---
