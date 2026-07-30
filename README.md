# Grupo Insights — Tema WordPress

Tema WordPress institucional para a área de **Insights/Blog** do Grupo End to
End (https://grupoendtoend.com.br/). Layout editorial, responsivo, com modo
claro/escuro, página inicial com os últimos posts, página de **histórico**
completo (linha do tempo com filtros) e página de **post único** otimizada
para leitura.

O tema completo está na pasta [`grupo-insights/`](./grupo-insights).

## Estrutura do tema

```
grupo-insights/
├── style.css                 # Cabeçalho obrigatório do tema (nome, versão, licença)
├── functions.php              # Setup, menus, imagens, scripts/estilos
├── screenshot.png             # Preview exibido em Aparência > Temas
├── readme.txt                 # Readme padrão de tema WordPress
├── header.php / footer.php    # Estrutura global (header sticky, footer com widgets)
├── searchform.php             # Formulário de busca customizado
├── front-page.php             # Página inicial: hero + destaque + últimos posts
├── index.php                  # Fallback de listagem (ex: página de posts separada)
├── page.php                   # Template padrão para páginas comuns
├── page-historico.php         # Template "Histórico de Posts" (linha do tempo + filtros)
├── single.php / comments.php  # Post completo + comentários
├── archive.php / category.php # Arquivos genéricos e de categoria
├── search.php / 404.php       # Busca e página não encontrada
├── inc/
│   ├── customizer.php         # Opções no Personalizador (cores, hero, redes sociais, rodapé)
│   ├── template-tags.php      # Helpers: tempo de leitura, meta, share, relacionados, paginação
│   ├── template-functions.php # Breadcrumb, callback de comentários, ajustes do core
│   └── polylang.php           # Textos do Customizer traduzíveis por idioma (Polylang)
├── template-parts/
│   ├── card.php                # Card de post reutilizado nos grids
│   └── content-none.php        # Estado vazio (sem posts / sem resultado de busca)
├── languages/
│   ├── grupo-insights.pot         # Modelo com todas as strings traduzíveis do tema
│   └── grupo-insights-en_US.mo    # Tradução em inglês já compilada (+ en_GB)
└── assets/
    ├── css/main.css            # Todo o design system (tokens, layout, dark mode, responsivo)
    ├── js/main.js               # Menu mobile, busca, dark mode, barra de progresso de leitura
    └── images/logo.png          # Logo oficial do Grupo End to End
```

## Como instalar

1. Compacte a pasta `grupo-insights` (o conteúdo dela, não uma pasta extra
   por cima) em um arquivo `grupo-insights.zip`.
2. No wp-admin: **Aparência > Temas > Adicionar novo > Enviar tema**, envie o
   `.zip` e clique em **Ativar**.
3. Alternativamente, via SFTP/SSH: copie a pasta `grupo-insights` para
   `wp-content/themes/` e ative em Aparência > Temas.

Requisitos: WordPress 6.0+ e PHP 7.4+.

## Configuração inicial (passo a passo)

### 1. Página inicial (últimos posts)
O template `front-page.php` já cobre a home automaticamente — funciona tanto
se em **Configurações > Leitura** você escolher "Seus últimos posts" quanto
"Uma página estática". Não é necessário nenhum passo extra para a home
mostrar os últimos posts.

### 2. Página de Histórico
1. Crie uma nova página em **Páginas > Adicionar nova**, com o título
   "Histórico" (ou o que preferir).
2. No painel lateral **Atributos da página**, em **Modelo**, selecione
   **"Histórico de Posts"**.
3. Publique a página. Ela já exibirá todos os posts organizados por ano,
   com busca e filtro por categoria (`/historico/?categoria=slug&busca=termo`).

### 3. Menus
Em **Aparência > Menus**, crie um menu e associe-o à posição **"Menu
Principal"** (cabeçalho) e, opcionalmente, outro à posição **"Menu do
Rodapé"**. Adicione a página de Histórico, categorias e páginas
institucionais que desejar.

### 4. Logo e identidade
A logo oficial do Grupo End to End (`assets/images/logo.png`) já é
configurada automaticamente como logo do site na primeira ativação do tema
— nenhum passo manual é necessário. Para trocá-la ou ajustar, vá em
**Aparência > Personalizar > Identidade do site** e envie uma nova imagem
(além de definir o ícone do site/favicon, que não vem pré-configurado).

### 5. Cores da marca
Em **Aparência > Personalizar > Cores da marca**, ajuste a **cor primária**
e a **cor de destaque (accent)**. Todo o tema usa CSS custom properties, então
a mudança se reflete em botões, tags, links e no gradiente do rodapé
automaticamente — não é necessário editar CSS.

### 6. Hero da página inicial
Em **Aparência > Personalizar > Hero da página inicial** é possível editar o
selo, título, subtítulo e o botão de destaque (texto/link) sem tocar em código.

### 7. Redes sociais e rodapé
Em **Aparência > Personalizar > Redes sociais** e **Rodapé**, informe as URLs
das redes sociais da empresa e o texto institucional exibido no rodapé.

### 8. Site multilíngue (Polylang)
Se o plugin **Polylang** estiver instalado e ativo com 2 ou mais idiomas
configurados, um seletor de idiomas aparece automaticamente no cabeçalho, ao
lado da busca — nenhuma configuração extra é necessária no tema. Sem o
Polylang ativo (ou com um único idioma), o seletor simplesmente não é
exibido.

O tema tem três tipos de conteúdo, cada um traduzido de um jeito diferente:

1. **Posts, páginas, categorias e menus** — já são multilíngues nativamente
   pelo Polylang (cada post/página tem sua tradução vinculada, e cada menu é
   atribuído a um idioma em Aparência > Menus). Nada a fazer no tema.
2. **Textos fixos da interface** ("Ver últimos posts", "Compartilhar",
   "Categorias", mensagens de busca vazia, etc.) — já vêm traduzidos para
   inglês (`en_US`/`en_GB`) nos arquivos `languages/grupo-insights-en_US.mo`
   e `grupo-insights-en_GB.mo`. O WordPress troca esses textos sozinho
   conforme o idioma que o Polylang está servindo — não é preciso configurar
   nada. Para adicionar outro idioma ou revisar as traduções, edite o
   `languages/grupo-insights.pot` (lista de todas as strings) com o Poedit
   (ou similar) e gere o `.po`/`.mo` do novo idioma nessa mesma pasta,
   seguindo o padrão de nome `grupo-insights-{locale}.mo` (ex.:
   `grupo-insights-es_ES.mo` para espanhol).
3. **Textos editáveis pelo Customizer** (título e subtítulo do hero, texto do
   botão "Falar com a gente", texto sobre a empresa no rodapé) — como são
   digitados pelo próprio administrador, não têm tradução pronta. Eles ficam
   disponíveis em **Idiomas > Tradução de strings** (grupo "Grupo Insights"),
   onde basta preencher o texto em cada idioma ativo. Sem preencher, o texto
   original (o que estiver no Customizer) é exibido em todos os idiomas.

## Recursos de UI/UX incluídos

- **Modo claro/escuro** automático (respeita o sistema operacional) com botão
  de alternância manual e persistência via `localStorage`.
- **Seletor de idiomas** no cabeçalho quando o Polylang está ativo.
- **Barra de progresso de leitura** no topo do post único.
- **Compartilhamento social** (LinkedIn, WhatsApp, X, e-mail) na lateral do post.
- **Posts relacionados** por categoria ao final de cada post.
- **Navegação entre posts** (anterior/próximo) com preview do título.
- **Busca** em painel flutuante no cabeçalho.
- **Linha do tempo** por ano na página de Histórico, com filtro por
  categoria e busca — sem necessidade de plugins.
- Totalmente responsivo (menu mobile, grids adaptáveis, timeline colapsada).

## Imagens recomendadas

- Logo: SVG ou PNG transparente, ~220×60px.
- Imagem destacada dos posts: mínimo 1400×900px (paisagem, 16:9 ou 4:3).
- O tema recorta automaticamente para os tamanhos `grupo-card` (800×500),
  `grupo-featured` (1400×900) e `grupo-thumb-sm` (240×180).

## Plugins

Nenhum plugin é obrigatório — o tema usa apenas APIs nativas do WordPress
(menus, widgets, Personalizador, comentários). Plugins de SEO (Yoast, Rank
Math) e de cache são opcionais e compatíveis normalmente.

## Licença

Distribuído sob GPLv2 (ou posterior), como o próprio WordPress. As fontes
Inter e Space Grotesk são carregadas via Google Fonts sob SIL Open Font
License.
