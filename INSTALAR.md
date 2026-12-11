# Dashboard Gamer · Como instalar

Sua coleção de jogos em cartas colecionáveis, rodando no seu computador.
Não precisa saber programar. Leva uns 10 minutos na primeira vez.

## 1. Instale o Docker Desktop (só uma vez)

Baixe em **https://www.docker.com/products/docker-desktop/**, instale e abra.
Espere aparecer "Docker Desktop is running" (a baleia fica parada na barra de tarefas).

> No Windows, se ele pedir para instalar o **WSL**, aceite e reinicie o PC.

## 2. Abra a pasta do Dashboard Gamer

Descompacte o arquivo `.zip` que você baixou (por exemplo, na Área de Trabalho).

- **Windows:** abra a pasta, clique na barra de endereço lá em cima, apague o que estiver escrito, digite `cmd` e aperte Enter. Abre uma janela preta já na pasta certa.
- **Mac:** abra o app **Terminal**, digite `cd ` (com espaço), arraste a pasta para dentro da janela e aperte Enter.

## 3. Ligue o Dashboard

Na janela preta, digite e aperte Enter:

```
docker compose up -d
```

Na primeira vez ele baixa algumas coisas (1 a 5 minutos). Quando terminar, aparece `Started`.

## 4. Abra no navegador

Acesse **http://localhost:8080/admin/**

Na primeira vez aparece a tela **Primeiro acesso**: escolha usuário e senha do seu admin.
Deixe marcado "Começar com 10 cartas de exemplo" se quiser ver como fica (dá para apagar depois).

Pronto! A sua coleção fica em **http://localhost:8080**

---

## Dia a dia

| Quero... | Comando (na pasta do Dashboard) |
|---|---|
| Desligar | `docker compose down` |
| Ligar de novo | `docker compose up -d` |
| Atualizar para uma versão nova | descompacte a versão nova na mesma pasta e rode `docker compose up -d --build` |
| Apagar TUDO e começar do zero | `docker compose down -v` (apaga cartas e capas!) |

Suas cartas e capas ficam salvas mesmo desligando o computador.

## Fazer backup das cartas

```
docker compose exec db mariadb-dump -u root -ptroque-esta-senha-root db_games > backup.sql
```

Guarde o arquivo `backup.sql` num lugar seguro.

## Deu problema?

- **"docker não é reconhecido"**: o Docker Desktop não está instalado ou não está aberto.
- **A página não abre**: espere 30 segundos e atualize. Confira se o Docker Desktop está aberto.
- **"port is already allocated"**: outro programa usa a porta 8080. No arquivo `docker-compose.yml`, troque `8080:80` por `8081:80` e acesse http://localhost:8081
- **Quero abrir no celular, na rede de casa**: no `docker-compose.yml`, troque `"127.0.0.1:8080:80"` por `"8080:80"` e acesse pelo IP do seu PC.
