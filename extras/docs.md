# University-System — Documentação Funcional e Rotas

## Sistema de Autenticação e Sessão

> Autenticação feita por **E-mail** e **Senha** (`password_hash` / `password_verify`).

- **Resumo de cadastro**:
  - **Alunos (`student`)**: cadastram-se diretamente pela área pública (`/user/cadastro`).
  - **Professores (`professor`) e Admins (`admin`)**: só podem ser cadastrados por um administrador autenticado (`/user/cadastroAdmin`). O primeiro administrador deve ser promovido diretamente no banco de dados.
- **Sessão e Segurança**:
  - Os dados do usuário autenticado ficam armazenados em `$_SESSION['user_info']` (incluindo `id`, `name`, `email` e `user_role`).
  - Todos os usuários logados podem alterar sua própria senha (`/user/alterarSenha`) e encerrar a sessão (`/user/logout`).
  - O bloqueio de rotas é centralizado em `core/Auth.php` e `core/Core.php`:
    - Visitantes não logados tentando acessar rotas restritas são redirecionados para `/user/login` (caminhos inexistentes caem em `/home/index`).
    - Usuários logados tentando acessar rotas de outro perfil ou caminhos inexistentes são redirecionados automaticamente para seu respectivo painel (`/home/student`, `/home/professor` ou `/home/admin`).

---

## Níveis de Acesso e Regras de Negócio

### 1. Aluno (`student`)
- Autocadastro na página pública.
- Visualiza os cursos cadastrados e pode se matricular em **apenas 1 curso por vez** (respeitando o limite `max_students` de vagas do curso).
- Visualiza as atividades do seu curso com filtro entre **Pendentes (`AP`)** e **Entregues (`AE`)**, incluindo a nota atribuída pelo professor (ou status *"Ainda não corrigido"*).
- Acessa os detalhes completos da atividade e faz download do material auxiliar enviado pelo professor.
- Envia a entrega da atividade (descrição + arquivo) **uma única vez por atividade** e somente **dentro do prazo (`due_date`)** no fuso `America/Sao_Paulo`.

### 2. Professor (`professor`)
- Cadastrado pela coordenação (`admin`).
- Pode estar vinculado a **1 curso por vez** (gerenciado pelo `admin`).
- Lança novas atividades para seu curso contendo título, descrição, prazo limite (`due_date` futuro), nota máxima (`0` a `100`) e arquivo auxiliar.
- Visualiza as entregas dos alunos do seu curso com filtro entre **Notas não atribuídas (`NA`)** e **Todas (`TD`)**.
- Faz download do arquivo entregue por cada aluno e atribui/atualiza a nota (`0` a `100`).

### 3. Administrador / Coordenação (`admin`)
- O primeiro admin é definido no banco; novos admins e professores são cadastrados via painel (`/user/cadastroAdmin`).
- Gerencia o CRUD completo de cursos:
  - Criar curso (com opção de vincular um professor livre ou deixar sem professor).
  - Listar todos os cursos cadastrados e visualizar detalhes completos.
  - Editar curso (impede reduzir `max_students` abaixo do número de alunos já matriculados).
  - Excluir curso (remove em cascata matrículas, atividades e entregas associadas).

### Upload de Arquivos (`fileService`)
- Limite máximo: **2 MB**.
- Validação real de MIME type via `finfo`: PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, JPEG e PNG.
- Sanitização automática do nome do arquivo e sufixo incremental (`arquivo(1).ext`) para evitar sobrescrita em `uploads/activities/` e `uploads/submissions/`.

---

## Mapa Completo de Rotas

### `homeController` (`/home/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/` ou `/home/index` | `index` | Público | Completo | Tela inicial do site (visitantes não logados) |
| `/home/student` | `student` | `student` | Completo | Menu principal do estudante |
| `/home/professor` | `professor` | `professor` | Completo | Menu principal do professor |
| `/home/admin` | `admin` | `admin` | Completo | Painel principal do administrador |

### `userController` (`/user/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/user/login` | `login` | Público | Completo | Login geral e redirecionamento por `user_role` |
| `/user/cadastro` | `cadastro` | Público | Completo | Autocadastro de estudantes |
| `/user/cadastroAdmin` | `cadastroAdmin` | `admin` | Completo | Cadastro de professores e administradores |
| `/user/alterarSenha` | `alterarSenha` | `student`, `professor`, `admin` | Completo | Troca de senha do usuário logado |
| `/user/logout` | `logout` | Público / Todos logados | Completo | Encerramento de sessão |

### `courseController` (`/course/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/course/criarCurso` | `criarCurso` | `admin` | Completo | Criação de curso e vínculo de professor livre |
| `/course/exibirCursos` | `exibirCursos` | `admin` | Completo | Relatório/listagem de cursos cadastrados |
| `/course/detalhesCurso/{id}` | `detalhesCurso` | `admin` | Completo | Exibição detalhada de um curso |
| `/course/editarCurso/{id}` | `editarCurso` | `admin` | Completo | Edição de dados, vagas e professor do curso |
| `/course/excluirCurso` | `excluirCurso` | `admin` | Completo | Exclusão de curso (via POST) |

### `enrollmentController` (`/enrollment/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/enrollment/matricula` | `matricula` | `student` | Completo | Listagem de cursos disponíveis para matrícula |
| `/enrollment/inscrever` | `inscrever` | `student` | Completo | Efetivação da matrícula no curso (via POST) |

### `activityController` (`/activity/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/activity/criarAtividade` | `criarAtividade` | `professor` | Completo | Criação de atividade com material auxiliar |
| `/activity/exibir` | `exibir` | `student` | Completo | Listagem de atividades pendentes (`AP`) ou entregues (`AE`) |
| `/activity/detalhesAtividade/{id}` | `detalhesAtividade` | `student` | Completo | Detalhes da atividade, links de download e entrega |
| `/activity/download/{id}` | `download` | `student` | Completo | Download do material auxiliar da atividade |

### `submissionController` (`/submission/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/submission/enviar/{id}` | `enviar` | `student` | Completo | Envio do arquivo e descrição da atividade pelo aluno |
| `/submission/exibir` | `exibir` | `professor` | Completo | Listagem de entregas não avaliadas (`NA`) ou todas (`TD`) |
| `/submission/download/{id}/?student={student_id}` | `download` | `professor` | Completo | Download do arquivo entregue pelo aluno |
| `/submission/devolutiva` | `devolutiva` | `professor` | Completo | Atribuição de nota à entrega do aluno (via POST) |

### `errorController` (`/error/...`)
| Rota | Método | Acesso | Status | Descrição |
| :--- | :--- | :--- | :--- | :--- |
| `/error/error_db` | `error_db` | Público / Todos logados | Completo | Tela de exibição de erros de conexão/query com o banco |