# Controle de Estoque MVC (PHP)

Sistema MVC em PHP com Bootstrap 5, DataTables, Select2, DatePicker, jQuery Mask, autenticação, controle de estoque com PEPS, e relatórios (DOMPDF).

## Requisitos

- PHP 8.1+
- Extensões: pdo_mysql
- MySQL (host: 127.0.0.1, porta: 3306)
- Composer (para instalar dompdf)

## Instalação

1. Clone o projeto dentro do seu servidor local
2. Aponte o DocumentRoot para `public/` (ou use um servidor embutido do PHP):

```bash
php -S 0.0.0.0:8080 -t public
```

3. Instale dependências PHP:

```bash
composer install
```

4. Acesse `http://localhost:8080`

Ao abrir, o sistema criará o banco `estoque_mvc` e as tabelas automaticamente.

## Tecnologias

- PHP MVC simples com roteador próprio
- Bootstrap 5 (CDN)
- DataTables, Select2, Bootstrap DatePicker, jQuery, jQuery Mask (CDNs)
- DOMPDF para emissão de PDFs

## Credenciais

Registre seu usuário em `/register` e acesse com `/login`.

## Observações

- Regras de formatação adaptadas ao Brasil (pt-BR): datas, máscaras e moeda.
- PEPS implementado na saída: consome lotes mais antigos primeiro.

## Olá! Eu sou Maycon Rodrigues👋

- 🔭 Tenho interesse em desenvolvimento full stack, engenharia de software e aprendizado contínuo.
- 🌱 Atualmente, estou aprendendo Java, Spring Boot, tecnologias de back-end e front-end, IA e processos automatizados.
- 👯 Estou procurando colaborar em projetos open source e soluções tecnológicas inovadoras.
- 📫 Como me encontrar: Você pode me contatar pelo LinkedIn ou por email em mayconsouza.rodrigues25@gmail.com
- 😄 Pronouns: Ele/Dele
- ⚡ Curiosidade: Gosto de resolver problemas complexos e encontrar soluções inovadoras, o que me motiva a constantemente aprimorar minhas habilidades técnicas.

