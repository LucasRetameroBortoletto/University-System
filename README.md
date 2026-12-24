# University System

Sistema web de gestão acadêmica desenvolvido em **PHP puro** (arquitetura **MVC + Camada de Services**) com banco de dados **PostgreSQL (PDO)**, sem uso de frameworks externos. A plataforma gerencia cursos, matrículas, lançamento de atividades com material auxiliar, entregas de alunos dentro do prazo e atribuição de notas pelos professores, contando com controle de sessão e bloqueio centralizado de rotas por nível de acesso (`student`, `professor` e `admin`).

---

## Demonstração por Perfil de Usuário

### Administrador (`admin`)
![Fluxo do Administrador](assets/admin.gif)

### Professor (`professor`)
![Fluxo do Professor](assets/professor.gif)

### Estudante (`student`)
![Fluxo do Estudante](assets/student.gif)

---

## Principais Funcionalidades

- **Autenticação e Autorização (`Core` + `Auth`)**:
  - Controle de acesso baseado em sessão (`$_SESSION['user_info']`) e papel do usuário (`user_role`).
  - Redirecionamento automático para o painel correspondente do usuário logado ao tentar acessar rotas sem permissão ou caminhos inexistentes.
  - Criptografia de senhas, alteração de senha autenticada e encerramento de sessão (`logout`).
- **Administrador (`admin`)**:
  - Cadastro de novos professores e administradores.
  - CRUD completo de cursos (criação, listagem, visualização detalhada, edição e exclusão), vinculando professores disponíveis (1 curso por professor) e definindo limite máximo de vagas.
- **Professor (`professor`)**:
  - Criação de atividades para o seu curso vinculado com título, descrição, prazo de entrega (`due_date`), nota máxima (`0` a `100`) e upload de arquivo auxiliar.
  - Visualização das entregas dos alunos (filtrando entre notas pendentes ou todas), download dos arquivos enviados e atribuição de notas.
- **Aluno (`student`)**:
  - Autocadastro na página pública e matrícula em curso com vagas disponíveis (limite de 1 matrícula ativa por aluno).
  - Listagem de atividades do curso (filtrando entre pendentes e entregues com exibição da nota), download do material auxiliar e envio de entrega até a data-limite.

---

## Tecnologias e Pré-requisitos

### Tecnologias Utilizadas
- **Back-end:** PHP 8+ (PDO, Sessions, `spl_autoload_register`, `finfo`)
- **Banco de Dados:** PostgreSQL
- **Front-end:** HTML5, CSS3
- **Arquitetura:** MVC (Model-View-Controller) + Camada de Serviços (`app/services`)

### Pré-requisitos de Ambiente
- **PHP 8.0 ou superior** (o projeto utiliza *union types* como `array | bool` e tipagem de retorno).
- **PostgreSQL 12 ou superior**.
- **Extensões do PHP habilitadas no `php.ini`**:
  - `pdo_pgsql` (conexão PDO com o PostgreSQL)
  - `fileinfo` (inspeção real de MIME type via `finfo` no upload de arquivos)
  - `mbstring` (validação e formatação de strings UTF-8 com `mb_strlen` e `mb_strimwidth`)

---

## Fluxo da Arquitetura (MVC + Service Layer)

O projeto separa o roteamento, a verificação de permissões, as regras de negócio e a persistência de dados em camadas bem definidas:

```mermaid
flowchart LR
    Req(["Requisição HTTP"]) --> Router["public/router.php"]
    Router --> Index["public/index.php (Sessão + Autoload)"]
    Index --> Core["core/Core.php (Front Controller)"]
    Core --> Auth{"core/Auth.php (Permissão por Role)"}
    Auth -- "Negado" --> Redirect(["Redirect (/user/login ou /home/role)"])
    Auth -- "Permitido" --> Ctrl["app/controllers/*Controller.php"]
    Ctrl --> Svc["app/services/*Service.php (Regras e Validações)"]
    Svc --> Mdl["app/models/*Model.php (Queries PDO)"]
    Mdl <--> DB[("PostgreSQL")]
    Ctrl --> View["app/views/template.php + View"]
```

- **`Core` & `Auth`:** Interpretam URLs amigáveis (`/controller/metodo/parametro`) e validam se o visitante ou `user_role` autenticado tem acesso à rota antes mesmo de instanciar o controller.
- **`Controllers`:** Recebem dados de `$_GET`, `$_POST` e `$_FILES`, acionam a camada de serviço e enviam os dados processados para as `Views`.
- **`Services`:** Concentram todas as validações de formulário, limites de vagas, prazos (`America/Sao_Paulo`), verificação de vínculo curso/usuário e manipulação segura de arquivos (`fileService`).
- **`Models`:** Executam exclusivamente operações SQL parametrizadas no PostgreSQL via PDO.

---

## Segurança Implementada

- **Prevenção contra SQL Injection:** Todas as queries utilizam *Prepared Statements* com `PDO::prepare()` e `bindParam()` / parâmetros nomeados.
- **Prevenção contra XSS (Cross-Site Scripting):** Dados dinâmicos exibidos nas views são escapados com `htmlspecialchars()`.
- **Senhas Criptografadas:** Uso de `password_hash(..., PASSWORD_DEFAULT)` no cadastro/troca de senha e `password_verify()` no login.
- **Controle de Acesso por Papel (RBAC) e Vínculo:** Além do bloqueio de rotas no `Auth.php`, os `Services` validam se a atividade ou entrega pertence de fato ao curso do aluno/professor logado antes de permitir downloads, envios ou notas.
- **Upload e Download Seguros (`fileService`):**
  - Validação do tipo MIME real pelo conteúdo binário do arquivo (`finfo` / `FILEINFO_MIME_TYPE`), permitindo apenas PDF, Word, Excel, PowerPoint, JPEG e PNG.
  - Limite máximo de **2 MB** por arquivo.
  - Sanitização de nomes com expressão regular e `basename()` (prevenindo *Path Traversal*) e sufixo incremental automático (`arquivo(1).ext`) contra sobrescrita.
- **Proteção de Credenciais:** Arquivo real de conexão `config/Database.php` ignorado no `.gitignore` (mantendo apenas `config/Database copy.php` como modelo).

---

## Diagrama de Casos de Uso

```mermaid
flowchart LR
    Visitante["Visitante (Não Autenticado)"]
    Aluno["Aluno (student)"]
    Professor["Professor (professor)"]
    Admin["Administrador (admin)"]

    subgraph Sistema["University System"]
        subgraph Publico["Acesso Público"]
            UC_Home(["Visualizar Página Inicial"])
            UC_CadAluno(["Cadastrar Conta de Aluno"])
            UC_Login(["Realizar Login"])
        end

        subgraph Conta["Conta (Usuários Autenticados)"]
            UC_Senha(["Alterar Senha"])
            UC_Logout(["Realizar Logout"])
        end

        subgraph ModuloAluno["Módulo do Aluno"]
            UC_VerCursos(["Listar Cursos e Vagas"])
            UC_Matricular(["Matricular-se em Curso (máx. 1)"])
            UC_VerAtv(["Listar Atividades (Pendentes / Entregues) e Notas"])
            UC_DetAtv(["Visualizar Detalhes da Atividade"])
            UC_BaixarMat(["Baixar Material Auxiliar"])
            UC_EnviarAtv(["Enviar Entrega de Atividade no Prazo"])
        end

        subgraph ModuloProfessor["Módulo do Professor"]
            UC_CriarAtv(["Criar Atividade com Prazo e Material"])
            UC_VerEntregas(["Listar Entregas dos Alunos (Pendentes / Todas)"])
            UC_BaixarEntrega(["Baixar Arquivo Enviado pelo Aluno"])
            UC_Avaliar(["Atribuir Nota / Devolutiva"])
        end

        subgraph ModuloAdmin["Módulo do Administrador"]
            UC_CadStaff(["Cadastrar Professor ou Admin"])
            UC_CriarCurso(["Criar Curso e Vincular Professor"])
            UC_ListarCursos(["Listar e Ver Detalhes de Cursos"])
            UC_EditarCurso(["Editar Curso e Vínculo de Professor"])
            UC_ExcluirCurso(["Excluir Curso"])
        end
    end

    Visitante --> UC_Home
    Visitante --> UC_CadAluno
    Visitante --> UC_Login

    Aluno --> UC_VerCursos
    Aluno --> UC_Matricular
    Aluno --> UC_VerAtv
    Aluno --> UC_DetAtv
    Aluno --> UC_BaixarMat
    Aluno --> UC_EnviarAtv
    Aluno --> UC_Senha
    Aluno --> UC_Logout

    Professor --> UC_CriarAtv
    Professor --> UC_VerEntregas
    Professor --> UC_BaixarEntrega
    Professor --> UC_Avaliar
    Professor --> UC_Senha
    Professor --> UC_Logout

    Admin --> UC_CadStaff
    Admin --> UC_CriarCurso
    Admin --> UC_ListarCursos
    Admin --> UC_EditarCurso
    Admin --> UC_ExcluirCurso
    Admin --> UC_Senha
    Admin --> UC_Logout
```

---

## Diagrama do Banco de Dados (DER)

```mermaid
erDiagram
    users ||--o| courses : "leciona (1:1 opcional)"
    users ||--o| enrollments : "matricula-se (1:1 opcional)"
    courses ||--o{ enrollments : "possui matriculas"
    courses ||--o{ activities : "possui atividades"
    users ||--o{ submissions : "realiza entregas"
    activities ||--o{ submissions : "recebe entregas"

    users {
        int id PK
        varchar name "NOT NULL (max 120)"
        varchar email UK "UNIQUE NOT NULL (max 255)"
        varchar password "NOT NULL (hash)"
        enum user_role "student | professor | admin"
        timestamp created_at "DEFAULT NOW()"
    }

    courses {
        int id PK
        varchar name_course UK "UNIQUE NOT NULL (max 120)"
        int max_students "NOT NULL (> 0)"
        text description "NOT NULL"
        timestamp created_at "DEFAULT NOW()"
        int professor_id FK "UNIQUE NULL -> users.id (ON DELETE SET NULL)"
    }

    enrollments {
        int student_id PK "FK -> users.id (ON DELETE CASCADE)"
        int course_id FK "NOT NULL -> courses.id (ON DELETE CASCADE)"
        timestamp created_at "DEFAULT NOW()"
    }

    activities {
        int id PK
        int course_id FK "NOT NULL -> courses.id (ON DELETE CASCADE)"
        varchar title "NOT NULL (max 255)"
        text description "NOT NULL"
        timestamp due_date "DEFAULT NULL"
        numeric max_grade "NOT NULL (0 a 100)"
        varchar file_url "Material auxiliar (max 500)"
        timestamp created_at "DEFAULT NOW()"
    }

    submissions {
        int student_id PK "FK -> users.id (ON DELETE CASCADE)"
        int activities_id PK "FK -> activities.id (ON DELETE CASCADE)"
        numeric grade "NULL ate correcao (0 a 100)"
        timestamp submitted_at "DEFAULT NOW()"
        varchar file_url "Arquivo entregue (max 500)"
        text description "NOT NULL"
    }
```

---

## Estrutura do Projeto (Tree)

```text
university-System/
├── app/
│   ├── controllers/
│   │   ├── activityController.php      # Criação, listagem, detalhes e download de atividades
│   │   ├── courseController.php        # CRUD completo de cursos (área admin)
│   │   ├── enrollmentController.php    # Listagem de cursos e matrícula do estudante
│   │   ├── errorController.php         # Exibição de erros de banco de dados
│   │   ├── homeController.php          # Landing page pública e painéis (student/professor/admin)
│   │   ├── submissionController.php    # Envio de entregas, download e atribuição de notas
│   │   └── userController.php          # Login, cadastro, cadastroAdmin, alterarSenha e logout
│   ├── models/
│   │   ├── activityModel.php           # Queries da tabela activities
│   │   ├── courseModel.php             # Queries da tabela courses
│   │   ├── enrollmentModel.php         # Queries da tabela enrollments
│   │   ├── submissionModel.php         # Queries da tabela submissions
│   │   └── userModel.php               # Queries da tabela users
│   ├── services/
│   │   ├── activityService.php         # Regras de negócio e validações de atividades
│   │   ├── courseService.php           # Regras de negócio e validações de cursos
│   │   ├── enrollService.php           # Controle de limite de vagas e matrícula única do aluno
│   │   ├── fileService.php             # Validação MIME/tamanho (2MB), upload e download seguro
│   │   ├── submissionService.php       # Validação de prazo, vínculo de curso, entrega e notas
│   │   └── userService.php             # Autenticação, hash de senhas e validações de usuário
│   └── views/
│       ├── activity/
│       │   ├── criar_atividade.php
│       │   ├── detalhesAtividade.php
│       │   ├── download.php
│       │   └── exibir.php
│       ├── course_admin/
│       │   ├── criarCurso.php
│       │   ├── detalhesCurso.php
│       │   ├── editarCurso.php
│       │   ├── excluirCurso.php
│       │   └── exibirCursos.php
│       ├── enrollment/
│       │   ├── exibir_cursos.php
│       │   └── inscrever.php
│       ├── error/
│       │   ├── errorUrl.php
│       │   └── error_db.php
│       ├── home/
│       │   ├── admin.php
│       │   ├── home.php
│       │   ├── professor.php
│       │   └── student.php
│       ├── submission/
│       │   ├── devolutiva.php
│       │   ├── download.php
│       │   ├── enviar.php
│       │   └── exibir.php
│       ├── user/
│       │   ├── alterarSenha.php
│       │   ├── cadastro.php
│       │   ├── cadastroAdmin.php
│       │   ├── login.php
│       │   └── logout.php
│       └── template.php                # Layout base que renderiza as views dinâmicas
├── assets/
│   ├── admin.gif                       # Demonstração do fluxo do Administrador
│   ├── professor.gif                   # Demonstração do fluxo do Professor
│   └── student.gif                     # Demonstração do fluxo do Estudante
├── config/
│   ├── Database copy.php               # Modelo de configuração da conexão PDO PostgreSQL
│   └── Database.php                    # Conexão ativa com o banco (ignorado pelo Git)
├── core/
│   ├── Auth.php                        # Controle de permissões de rotas por user_role
│   ├── Controller.php                  # Classe base dos controllers
│   └── Core.php                        # Front controller e tratamento de rotas amigáveis
├── extras/
│   ├── database.md                     # Script SQL completo do banco PostgreSQL
│   └── docs.md                         # Documentação funcional, regras e mapa de rotas
├── public/
│   ├── autoload.php                    # Carregamento automático das classes
│   ├── index.php                       # Inicialização de sessão e bootstrap do Core
│   └── router.php                      # Roteador para o servidor embutido do PHP
├── styles/
│   └── style.css                       # Folha de estilos
├── uploads/
│   ├── activities/                     # Materiais auxiliares enviados pelos professores
│   └── submissions/                    # Entregas de atividades enviadas pelos alunos
├── .gitignore
└── README.md
```

---

## Como Configurar e Executar

1. **Banco de Dados (PostgreSQL)**:
   - Crie um banco de dados no PostgreSQL e execute o script SQL disponível em [`extras/database.md`](extras/database.md).

2. **Configuração da Conexão**:
   - Copie o arquivo `config/Database copy.php` para `config/Database.php` e preencha suas credenciais (`$host`, `$user`, `$dbname`, `$password`), garantindo que a propriedade da conexão seja estática (`private static $conn;`).

3. **Primeiro Usuário Administrador**:
   - Cadastre uma conta normalmente em `/user/cadastro` (para gerar o `password_hash`) e promova-a a administrador no PostgreSQL:
     ```sql
     UPDATE users SET user_role = 'admin' WHERE email = 'seu_email@exemplo.com';
     ```

4. **Iniciando o Servidor**:
   - Na raiz do projeto, inicie o servidor embutido do PHP apontando para `public`:
     ```bash
     php -S localhost:8000 -t public public/router.php
     ```
   - Acesse `http://localhost:8000` no navegador.

---

## Documentação Complementar

- [**Documentação Funcional e Mapa de Rotas (`extras/docs.md`)**](extras/docs.md): Detalhamento completo das regras de negócio por nível de acesso e tabela de todas as rotas e métodos dos controllers.
- [**Script do Banco de Dados (`extras/database.md`)**](extras/database.md): DDL completo do PostgreSQL (`ENUM`, tabelas, constraints e chaves estrangeiras).