# University-System

## Sistema de login

> Feito por EMAIL e SENHA
- ***Resumo*** : Alunos se cadastram na pagina inicial site, professores por admins (cordenação), Admins só podem ser cadastrados por outros admins {o primeiro admin devera ser criado direto pelo banco de dados}
- Alunos, professores e admins podem alterar senha e email {Apenas quando logados}

### Niveis de acesso
- Admin (cordenação)
- Professor 
- Aluno 


### Alunos 

> Se cadastram na pagina inicial
---
- Podem se matricular (Apenas 1 curso/materia por vez)
- Podem ver tarefas
- Podem fazer upload de arquivos (tarefas)
- Ver nota geral
- Ver nota por atividade 
- Ver atividades pendentes / concluidas 
 
### Professores 

> São cadastrados pela cordenação (Admin).
---
> O professor pode remover alunos do curso.
> Cada curso possui um limite de alunos 
--- 
- Possuem um curso/materia vinculados ao seu nome (1 por vez){--> administrado pela cordenação}
- Podem lançar atividades
- Podem atribuir notas a atividades (de cada aluno)
- Podem atribuir prazos a atividades (após prazo bloqueada)
- Podem ver atividades entregues pelos alunos
- Podem add material auxiliar em atividades (arquivos)
- Podem ver alunos aprovados / reprovados (média geral, todas as atividades possuem o mesmo peso)


### Admin 

> Ao menos no inicio -> O primeiro deve ser cadastrado manualmente 
> Os demais admin só podem ser cadastrados/removidos por outro admin
---
- Podem cadastrar professores
- Podem cadastrar materias/cursos



### Rotas (anotações) --> Os dados do usuario ficam salvos em session user_info, salvas após o login

# User

## Login (geral) -> /user/login --Diferenciação de niveis (check)-- Complete

## cadastro (estudante) -> /user/cadastro --- Complete

## cadastroAdmin --> /user/cadastroAdmin --- Complete


# Home

## Index -> url vazia (tela padrão site) ---- Complete

## student -> /home/student/

## professor -> /home/professor/

## admin -> /home/admin

# Course 

## criarCurso -> /course/criarCurso --- Complete

## Relatorio de cursos -> /course/exibirCursos -- Complete

## Editar cursos -> /course/editar -- DEVING


