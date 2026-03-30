# App Mail Send - Configuração e Documentação

Este projeto é um sistema de envio de e-mails desenvolvido como parte do **Curso de Desenvolvimento Web Completo** (Udemy). Ele foi refatorado para seguir boas práticas de segurança, utilizando variáveis de ambiente para esconder credenciais sensíveis.

## 🚀 Principais Mudanças

1.  **Refatoração de Segurança**:
    -   Remoção de e-mail e senha do código-fonte.
    -   Implementação do arquivo `.env` para gerenciar configurações.
2.  **Modernização de Dependências**:
    -   Migração para o **Composer** para gerenciar o `PHPMailer` e o `phpdotenv`.
    -   Uso do `autoload.php` para carregamento automático de classes.
3.  **Documentação**:
    -   Criação deste `README.md` com instruções detalhadas de instalação e execução.
    -   Criação de `.env.example` como modelo de configuração.

---

## 🛠️ Como Rodar o Projeto

Siga os passos abaixo para configurar e executar o projeto em sua máquina.

### 1. Pré-requisitos
- **PHP 7.4 ou superior** instalado.
- **Composer** instalado globalmente.

### 2. Instalação de Dependências
Abra o terminal na raiz do projeto e execute:
```bash
composer install
```
Isso criará a pasta `vendor` com todas as bibliotecas necessárias.

### 3. Configuração do Ambiente
Se você ainda não tem o arquivo `.env`, copie o exemplo:
```bash
cp .env.example .env
```
Edite o arquivo `.env` e insira suas credenciais de SMTP (ex: Gmail). 
> [!NOTE]
> Se estiver usando o Gmail, você precisará gerar uma **Senha de App** nas configurações de segurança da sua conta Google.

### 4. Executando o Servidor
Você pode usar o servidor embutido do PHP para testar rápido:
```bash
php -S localhost:8080 -t publico
```
Agora acesse `http://localhost:8080` no seu navegador.

---

## 📂 Arquivos Importantes

- `composer.json`: Configuração das dependências.
- `.env`: Suas credenciais atuais (protegido pelo .gitignore).
- `.env.example`: Modelo para novos usuários.
- `.gitignore`: Evita o envio de dados sensíveis para o repositório.
- `private/processa_envio.php`: Lógica atualizada para usar variáveis de ambiente.

---
