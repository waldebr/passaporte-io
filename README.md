# 🎫 Passaporte.io

O **Passaporte.io** é uma plataforma direta ao ponto para gerenciar e se inscrever em eventos (sejam palestras de tecnologia, shows ou workshops). Desenvolvi esse projeto como um MVP focado em resolver dois problemas principais: dar autonomia para os organizadores controlarem seus eventos e garantir que os participantes consigam se inscrever sem dores de cabeça.

---

## 🔥 O que o sistema faz?

* **Divisão de Perfis (ACL):** O sistema sabe exatamente quem é organizador e quem é participante. Um não consegue acessar a área do outro nem burlar as URLs.
* **Inscrição sem "Double-Booking":** Usei travas direto no banco de dados (`lockForUpdate`). Se um evento tiver apenas 1 vaga restante e 10 pessoas clicarem juntas, o sistema enfileira as requisições certinho e só aceita uma, sem estourar a capacidade.
* **Voucher Único:** Assim que o participante se inscreve, o sistema gera um código de ingresso exclusivo para ele.
* **Segurança na Exclusão:** Um organizador não pode simplesmente apagar um evento se já tiver pessoas inscritas nele (evitando o famoso "golpe" do evento cancelado sem aviso).

---

## 📂 Como estruturei as pastas

O projeto usa o **Laravel 11**, concentrando toda a lógica onde realmente importa:

```text
passaporte-io/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Onde fica a lógica das ações (fazer login, inscrever, etc.)
│   │   ├── Middleware/        # Os "porteiros" que barram acessos indevidos
│   │   └── Requests/          # Validação dos formulários (regras de e-mail único, tamanho de imagem)
│   └── Models/                # Os modelos do banco e os relacionamentos (User, Event, Category)
├── database/
│   ├── migrations/            # A estrutura das tabelas do banco de dados
│   └── seeders/               # Dados de teste para não precisar cadastrar tudo do zero
├── resources/
│   └── views/                 # As telas do sistema usando Blade e DaisyUI
└── routes/
    └── web.php                # Onde todas as URLs do site estão amarradas
