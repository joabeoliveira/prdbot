# 📄 PRD: Sistema de Acompanhamento de Processos Licitatórios

## 1. Sumário Executivo
- **Visão Geral:** Este produto é um sistema web desenvolvido em PHP puro para o acompanhamento de processos licitatórios. Ele permitirá que os usuários registrem, monitorem e gerenciem os prazos e requisitos das licitações em andamento, integrando-se com o n8n para automatizar o envio de mensagens e notificações relacionadas a prazos e eventos críticos.
- **Objetivo Principal:** Facilitar o gerenciamento de processos licitatórios, garantindo que os usuários sejam notificados de prazos importantes, minimizando o risco de perda de oportunidades e garantindo conformidade com as exigências legais.

## 2. Contexto do Problema e Persona
- **Problema:** Acompanhar prazos licitatórios é uma tarefa manual e propensa a erros, levando a perdas financeiras e oportunidades de negócios. A falta de um sistema centralizado impede que as empresas gerenciem efetivamente suas licitações.
- **Público-Alvo:** 
  - Gestores de Compras
  - Analistas de Licitações
  - Profissionais de Compliance
- **Cenário Atual:** Atualmente, o acompanhamento de processos licitatórios é feito via planilhas e e-mails, o que resulta em falta de visibilidade e dificuldades na automação de lembretes e notificações.

## 3. Objetivos de Negócio (KPIs)
- **Métricas de Sucesso:**
  - **Taxa de Conformidade com Prazos:** Aumentar para 90% no primeiro ano.
  - **Redução do Custo de Oportunidade:** Diminuir em 30% o número de licitações perdidas por falta de acompanhamento.
  - **Satisfação do Usuário:** Atingir uma pontuação média de 4,5/5 em feedback de usuários.
- **Impacto Esperado:** Espera-se que o sistema melhore a eficiência operacional, reduza perdas financeiras e aumente a taxa de sucesso em processos licitatórios.

## 4. Requisitos Funcionais (User Stories)

| ID  | Ator               | Necessidade (Story)                             | Prioridade     |
|-----|--------------------|-------------------------------------------------|-----------------|
| RF01| Gestor de Compras   | Eu quero registrar novos processos licitatórios para que eu possa monitorá-los. | P0 (Crítico)    |
| RF02| Gestor de Compras   | Eu quero visualizar uma lista de processos licitatórios para que eu possa gerenciar minha carga de trabalho. | P0 (Crítico)    |
| RF03| Gestor de Compras   | Eu quero receber notificações automáticas de prazos para que eu não perca datas importantes. | P1 (Alto)       |
| RF04| Analista de Licitações | Eu quero editar informações dos processos licitatórios para garantir que os dados estejam sempre atualizados. | P2 (Médio)      |
| RF05| Gestor de Compras   | Eu quero gerar relatórios sobre o status dos processos para que eu possa apresentar resultados à diretoria. | P2 (Médio)      |

## 5. Requisitos Não-Funcionais e Restrições
- **Performance:** O sistema deve ter um tempo de resposta inferior a 2 segundos para operações de leitura e 3 segundos para operações de escrita.
- **Escalabilidade:** O sistema deve suportar até 500 usuários simultâneos sem degradação de performance.
- **Segurança:** O sistema deve estar em conformidade com LGPD, garantindo a proteção de dados pessoais e sensíveis, através de criptografia e controle de acesso.

## 6. Fluxo do Usuário e Experiência (UX)
1. **Login:** O usuário deve autenticar-se no sistema.
2. **Dashboard:** O usuário visualizará um painel com uma lista de processos licitatórios.
3. **Registro de Processo:** O usuário poderá registrar novos processos, inserindo detalhes como nome, data de abertura, data de encerramento, e status.
4. **Edição de Processo:** O usuário poderá editar os dados de um processo já registrado.
5. **Notificações:** O sistema enviará automaticamente notificações para o usuário através do n8n, conforme as datas dos prazos se aproximarem.
6. **Relatórios:** O usuário poderá gerar relatórios com a situação dos processos.

## 7. Arquitetura Técnica Sugerida
- **Frontend:** HTML/CSS/JavaScript puro para a interface do usuário.
- **Backend:** PHP puro para a lógica do servidor, utilizando um framework minimalista para gerenciamento de rotas.
- **Database:** MySQL para armazenamento dos dados dos processos licitatórios.
- **Integrações:**
  - **n8n:** Para automação de notificações via e-mail ou SMS.
  - **API de E-mail/SMS:** Para envio de mensagens.

## 8. Roadmap de Lançamento (Fases)
- **MVP:** O MVP incluirá funcionalidades básicas de registro, visualização e edição de processos, além da integração com o n8n para notificações de prazos.
- **V1.1:** Adição de relatórios de status, melhorias na interface do usuário e feedback de usuários.
- **V2.0:** Implementação de funcionalidades de colaboração entre usuários e integração com plataformas de terceiros para maior abrangência.

--- 

Este PRD estabelece uma base sólida para o desenvolvimento do sistema de acompanhamento de processos licitatórios, focando na eficiência, automação e conformidade.