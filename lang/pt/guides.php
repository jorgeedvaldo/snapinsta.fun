<?php

return [
    'nav' => 'Guias',
    'title' => 'Guias de Instagram e Ferramentas Grátis para Criadores | SnapInsta.fun',
    'desc' => 'Guias práticos sobre tamanhos de imagem, legendas, qualidade de vídeo, backup, permissões e segurança, com redimensionador de fotos e contador de legendas.',
    'h1' => 'Guias de Instagram e ferramentas para criadores',
    'sub' => 'Ajuda clara e prática para publicar melhor, proteger a sua conta e guardar o seu próprio trabalho em segurança.',
    'home_h' => 'Guias e ferramentas para criadores',
    'home_text' => 'Publica as suas próprias fotos e vídeos? Estes guias explicam os detalhes que fazem diferença, e dois deles incluem uma ferramenta grátis que funciona no navegador.',
    'all' => 'Ver todos os guias',
    'more' => 'Continue lendo',
    'has_tool' => 'Inclui ferramenta grátis',
    'sources' => 'Fontes oficiais',
    'published' => 'Publicado em :date',

    'resizer' => [
        'h' => 'Redimensionador de fotos para Instagram',
        'text' => 'Escolha uma foto sua e um formato. A imagem é processada dentro do seu navegador e nunca é enviada para o nosso servidor.',
        'file' => 'Foto',
        'format' => 'Formato',
        'formats' => ['portrait' => 'Retrato 4:5', 'tall' => 'Retrato alto 3:4', 'square' => 'Quadrado 1:1', 'landscape' => 'Paisagem 1.91:1', 'story' => 'Story / capa de Reel 9:16'],
        'fit' => 'Como encaixar a foto',
        'crop' => 'Preencher o quadro (corta as bordas)',
        'pad' => 'Mostrar a foto inteira (acrescenta borda branca)',
        'position' => 'Posição do corte',
        'save' => 'Salvar JPG',
        'small' => 'Esta foto é menor do que o formato escolhido, por isso será ampliada e pode perder nitidez.',
        'error' => 'Não foi possível abrir este arquivo como imagem. Tente um JPG, PNG ou WebP.',
        'preview' => 'Prévia da foto redimensionada',
    ],
    'counter' => [
        'h' => 'Contador de legendas',
        'text' => 'Escreva ou cole a sua legenda. O texto não sai do seu navegador.',
        'label' => 'A sua legenda',
        'chars' => 'Caracteres (de 2.200)',
        'words' => 'Palavras',
        'hashtags' => 'Hashtags',
        'mentions' => 'Menções',
        'preview' => 'Primeiros 125 caracteres, mais ou menos o que se vê antes de “mais”:',
        'over' => 'A legenda passa do limite de 2.200 caracteres.',
    ],

    'items' => [
        'sizes' => [
            'title' => 'Tamanhos de Imagem do Instagram: Todos os Formatos e Redimensionador Grátis',
            'desc' => 'Que tamanho usar em posts, carrosséis, Stories e capas de Reels, o que é cortado na grade do perfil e um redimensionador grátis que funciona no navegador.',
            'h1' => 'Tamanhos de imagem do Instagram: todos os formatos explicados',
            'lead' => 'Se for para decorar um só número, que seja 1080. Exporte as fotos com 1080 pixels de largura, escolha a altura que favorece a imagem e deixe o que importa longe das bordas.',
            'sections' => [
                ['Os tamanhos num relance', [
                    ['table' => [['Onde', 'Proporção', 'Pixels', 'Bom para'], [
                        ['Post em retrato', '4:5', '1080 × 1350', 'A escolha mais segura para quase tudo'],
                        ['Post em retrato alto', '3:4', '1080 × 1440', 'Fotos de celular, que em geral já são 3:4'],
                        ['Post quadrado', '1:1', '1080 × 1080', 'Produtos, logotipos, artes gráficas'],
                        ['Post em paisagem', '1.91:1', '1080 × 566', 'Panoramas e cenas largas'],
                        ['Story, Reel, capa de Reel', '9:16', '1080 × 1920', 'Tudo o que ocupa a tela inteira'],
                    ]]],
                    'Quanto mais alta a imagem, mais espaço ela ocupa enquanto a pessoa rola a tela. Por isso o 4:5 é a recomendação habitual há anos. O 3:4 chegou mais tarde e algumas ferramentas de agendamento e de anúncios ainda param no 4:5. Se você publica por uma delas, o 4:5 evita surpresas.',
                ]],
                ['Redimensione uma foto agora', [
                    ['tool' => 'resizer'],
                ]],
                ['O que acontece quando a foto tem outro tamanho', [
                    'O Instagram não recusa uma foto por ser grande. Ele a reduz e comprime de novo, e é nessa segunda compressão que sofrem os detalhes finos: cabelo, grama, letras pequenas. Um arquivo que já chega com 1080 pixels de largura dá menos trabalho ao aplicativo e perde menos.',
                    'Com fotos pequenas o problema é o contrário: são esticadas, e nenhum programa inventa detalhe que não foi gravado. Se a imagem tem só 600 pixels de largura, costuma ficar melhor com uma borda branca em volta do que ampliada.',
                    'Quando a proporção não bate, o aplicativo corta. Decidir o corte antes de publicar é a diferença entre uma foto composta e uma foto em que alguém ficou sem a testa.',
                ]],
                ['A grade do perfil corta tudo em 3:4', [
                    'O perfil já não mostra quadrados. As miniaturas agora são mais altas do que largas, em 3:4. Um post quadrado perde, portanto, um pouco dos lados na grade, embora abra inteiro quando alguém toca nele. Um post 4:5 perde apenas uma faixa fina.',
                    'Se você faz capas com título, coloque o texto na parte central e deixe cerca de 10% de margem de cada lado. Assim ele resiste tanto à grade como à visualização completa.',
                ]],
                ['Zonas seguras em Stories e Reels', [
                    'A imagem 9:16 enche a tela, mas os botões ficam por cima dela. O nome da conta cobre o topo; a caixa de resposta, a legenda, o nome do áudio e os ícones cobrem a base e o lado direito. Como regra prática, numa arte de 1080 × 1920 deixe os 250 pixels de cima e os 340 de baixo sem texto nem rostos.',
                    'São valores aproximados e prudentes, porque variam com o celular e a versão do aplicativo. O teste que conta é abrir o rascunho no seu próprio telefone antes de publicar.',
                ]],
                ['Configurações de exportação que funcionam', [
                    ['ul' => [
                        'JPG para fotografias, com qualidade entre 80 e 90%. Acima disso o arquivo cresce sem ganho visível depois da compressão do Instagram.',
                        'PNG para capturas de tela, gráficos e artes de cor lisa, em que o JPG deixa manchas à volta das letras.',
                        'Perfil de cor sRGB. Fotos em perfis mais amplos podem parecer apagadas em algumas telas.',
                        'Nitidez só depois de redimensionar, e pouca.',
                        'Num carrossel, use a mesma proporção em todas as imagens: a primeira define o formato das restantes.',
                    ]],
                ]],
            ],
        ],

        'captions' => [
            'title' => 'Como Escrever Legendas para Instagram que as Pessoas Leem (com Contador)',
            'desc' => 'Como estruturar uma legenda: primeira frase, quebras de linha, chamada para ação e hashtags, com exemplos comentados e contador de caracteres grátis.',
            'h1' => 'Como escrever legendas que as pessoas realmente leem',
            'lead' => 'A maioria das legendas falha na primeira linha. O aplicativo esconde o resto atrás do “mais”, e a abertura tem de merecer esse toque sozinha.',
            'sections' => [
                ['Confira a sua legenda', [
                    ['tool' => 'counter'],
                ]],
                ['O principal vem primeiro', [
                    'Cabem 2.200 caracteres numa legenda, mas no feed só se veem mais ou menos os primeiros 125. “Oi, gente!”, filas de emojis e “Post novo!” gastam esse espaço à toa. Comece pelo que o leitor ganha.',
                    ['table' => [['Abertura fraca', 'Abertura mais forte'], [
                        ['Oi, gente! Hoje vim falar de pão caseiro…', 'Seu pão não cresce porque a água estava quente demais.'],
                        ['Muito feliz de mostrar este projeto!', 'Esta cozinha ganhou 3 m² sem derrubar uma parede.'],
                        ['Dicas para a sua próxima viagem', 'Viajei 10 dias com uma mochila de 7 kg. A lista está aqui.'],
                    ]]],
                    'As três aberturas fortes trazem um detalhe concreto. São também esses detalhes que ajudam na busca, já que o Instagram usa as palavras da legenda para perceber o assunto do post.',
                ]],
                ['Uma estrutura que serve para quase tudo', [
                    ['ol' => [
                        'Abertura: uma frase com o resultado, o problema ou a surpresa.',
                        'Contexto: quem, onde ou por quê, em duas ou três frases curtas.',
                        'Conteúdo: os passos, os ingredientes, a lição. Uma ideia por linha.',
                        'Um pedido: uma pergunta fácil de responder ou um motivo para salvar o post.',
                    ]],
                    'Um pedido só. “Curta, comente, compartilhe, salve e clique no link da bio” vira ruído. “Qual das duas você escolheria?” recebe respostas, porque responder leva três segundos.',
                ]],
                ['Um exemplo comentado', [
                    ['quote' => 'Esta jaqueta custou R$ 40 e duas horas do meu domingo. Achei num brechó, com o forro rasgado e um botão a menos. Troquei o forro por uma camisa velha, mudei os botões 2 cm para a esquerda e lavei duas vezes em água fria. O mais difícil foi a gola: da próxima vez passo vapor antes de costurar. Você teria mantido os botões originais?'],
                    'Abre com números, conta uma história pequena, admite um erro e termina com uma pergunta simples. Nada ali serviria debaixo da foto de outra pessoa, e esse é um bom teste para qualquer legenda.',
                ]],
                ['Quebras de linha e leitura', [
                    'Quebre o texto a cada uma ou duas frases. No celular, cinco linhas seguidas já parecem um muro. Se as quebras desaparecem, veja se ficou um espaço no fim da linha anterior e evite editar a legenda várias vezes depois de publicar.',
                    'Fuja das “letras diferentes” dos geradores de copiar e colar. Não são fontes, são símbolos matemáticos parecidos com letras. Os leitores de tela podem soletrá-los um a um ou ignorá-los, e a busca não os reconhece como palavras.',
                ]],
                ['Quantas hashtags?', [
                    'Menos do que se imagina. Durante anos o limite técnico foi 30. Desde o fim de 2025, várias ferramentas de publicação relatam que o Instagram só aceita cinco em posts novos, enquanto artigos antigos continuam citando 30. De três a cinco hashtags precisas cabem nos dois limites.',
                    'Prefira as que descrevem a imagem (#paodefermentacaonatural, #arteurbanasp) às gigantes e genéricas (#love, #instagood), onde um post some em segundos.',
                ]],
            ],
        ],

        'quality' => [
            'title' => 'Por que os Vídeos Ficam Borrados no Instagram e Como Resolver',
            'desc' => 'As causas reais dos vídeos desfocados no Instagram, do envio à exportação e à luz, e uma lista rápida para publicar Reels mais nítidos.',
            'h1' => 'Por que os seus vídeos ficam borrados no Instagram, e como resolver',
            'lead' => 'O Instagram comprime todos os vídeos. Isso não se desliga, mas dá para entregar um arquivo que aguenta bem a compressão.',
            'sections' => [
                ['Primeiro, descubra onde a qualidade se perde', [
                    'Abra o arquivo original na galeria, em tela cheia. Se já estiver borrado, o problema é a gravação. Se o original está nítido e o publicado não, é a exportação ou o envio. Se só algumas pessoas veem mal, provavelmente é a internet delas: em redes lentas o Instagram baixa a resolução.',
                    ['table' => [['O que se vê', 'Causa provável', 'O que tentar'], [
                        ['Sem nitidez do começo ao fim', 'Resolução baixa ou zoom digital', 'Gravar em 1080p e chegar mais perto em vez de usar zoom'],
                        ['Quadradinhos e borrões no movimento', 'Detalhe demais para a taxa de bits', 'Câmera firme e fundo mais simples'],
                        ['Granulado nas partes escuras', 'Pouca luz', 'Gravar perto da janela ou acender mais uma luz'],
                        ['Nítido na galeria, ruim no aplicativo', 'Envio em modo econômico', 'Ativar o envio em alta qualidade'],
                        ['Borrado só logo depois de publicar', 'Processamento por terminar', 'Esperar e ver de novo mais tarde'],
                    ]]],
                ]],
                ['Ative o envio em alta qualidade', [
                    'O Instagram tem uma opção para carregar sempre com a qualidade mais alta. Abra o perfil, entre no menu de configurações e procure a parte de uso de dados ou qualidade de mídia; o lugar exato muda de versão para versão. Desligada, o aplicativo pode reduzir mais o vídeo nos dados móveis. Ligada, o envio demora mais, então use o Wi-Fi.',
                    'Na mesma tela, veja se a economia de dados está ativa. Ela afeta o que você assiste e pode fazer um vídeo perfeito parecer ruim só para você.',
                ]],
                ['Exporte o arquivo certo', [
                    ['ul' => [
                        'Resolução: 1080 × 1920 para vídeo vertical. O Instagram pede no mínimo 720 pixels.',
                        'Quadros por segundo: 30. Com 60, os mesmos dados se dividem pelo dobro de imagens.',
                        'Formato: MP4 com vídeo H.264 e áudio AAC, a combinação mais compatível.',
                        'Taxa de bits: entre 8 e 12 Mbps é um bom ponto de partida para 1080p a 30 quadros. Muito mais só deixa o envio lento.',
                        'HDR: se as cores ficam lavadas ou claras demais depois de publicar, grave em modo normal (SDR).',
                    ]],
                    'Enviar em 4K raramente ajuda. O arquivo é reduzido de qualquer forma, e você não controla como.',
                ]],
                ['Não comprima duas vezes', [
                    'Cada exportação e cada envio por aplicativo de mensagens tira detalhe que não volta. Uma sequência comum é gravar, editar, mandar para um colega no WhatsApp, baixar, pôr legendas noutro aplicativo e publicar. São quatro ou cinco compressões antes de chegar a do Instagram.',
                    'Mantenha o projeto num só editor até a exportação final. Se o arquivo tiver de passar de um aparelho para outro, use cabo, nuvem, AirDrop ou Quick Share, ou mande como documento.',
                ]],
                ['Grave pensando na compressão', [
                    'Comprimir é descrever o que muda de uma imagem para a seguinte. Quando tudo se mexe (confete, ondas, folhas, câmera tremida) há coisa demais para descrever, e a imagem se desfaz em blocos. Tripé, fundo calmo e boa luz melhoram mais o resultado do que um celular mais caro.',
                    'E limpe a lente. Parece bobagem, mas a marca de um dedo é das causas mais comuns de vídeo esbranquiçado.',
                ]],
                ['Lista de um minuto', [
                    ['ol' => [
                        'Lente limpa, luz à frente da pessoa, sem zoom digital.',
                        'Gravado em 1080p a 30 quadros.',
                        'Exportado uma única vez, direto do editor.',
                        'Alta qualidade ativada e Wi-Fi ligado.',
                        'Conferido noutro celular alguns minutos depois.',
                    ]],
                ]],
            ],
            'links' => [['Central de Ajuda do Instagram: tamanho e qualidade dos Reels', 'https://help.instagram.com/1038071743007909']],
        ],

        'backup' => [
            'title' => 'Como Fazer Backup da Conta do Instagram pelo Caminho Oficial',
            'desc' => 'Exporte fotos, vídeos, mensagens e comentários com a ferramenta oficial do Instagram, escolha entre HTML e JSON e guarde uma cópia que dure.',
            'h1' => 'Como fazer backup da sua conta do Instagram pelo caminho oficial',
            'lead' => 'Contas são invadidas, desativadas por engano ou apagadas num momento de irritação. A exportação do próprio Instagram entrega uma cópia de quase tudo, sem que você confie a sua senha a ninguém.',
            'sections' => [
                ['O que vem no arquivo', [
                    'Você recebe os posts, Reels e Stories guardados na conta, as mensagens, comentários, curtidas, seguidores, dados do perfil e histórico de acesso. Dá para pedir tudo ou só algumas categorias.',
                    'Não vêm os posts de outras pessoas. O que você salvou aparece como uma lista de links, não como fotos e vídeos.',
                ]],
                ['O pedido, passo a passo', [
                    ['ol' => [
                        'Abra o seu perfil, toque no menu e entre na Central de Contas.',
                        'Escolha “Suas informações e permissões”.',
                        'Escolha a opção de exportar as informações (versões antigas dizem “Baixar suas informações”) e crie uma exportação.',
                        'Selecione a conta do Instagram e depois tudo ou só as categorias que quiser.',
                        'Escolha exportar para o dispositivo, ponha o intervalo de datas em “Desde o início” e a qualidade de mídia em alta.',
                        'Escolha HTML ou JSON e confirme.',
                    ]],
                    'O intervalo de datas e a qualidade são as opções que mais gente deixa passar. Conforme a versão, o padrão pode ser um período recente e qualidade média, e aí o backup fica incompleto sem qualquer aviso.',
                ]],
                ['HTML ou JSON?', [
                    ['table' => [['', 'HTML', 'JSON'], [
                        ['Abre com', 'Qualquer navegador', 'Programas e scripts'],
                        ['Melhor para', 'Ler e rever as suas lembranças', 'Importar para outro serviço ou analisar dados'],
                        ['Escolha se', 'Só quer um backup', 'Você ou um programador vai tratar os dados'],
                    ]]],
                    'Na dúvida, HTML. As fotos e os vídeos são os mesmos nos dois.',
                ]],
                ['Quando o arquivo fica pronto', [
                    'Contas pequenas podem ficar prontas em horas; as grandes podem levar dias. O Instagram avisa, e o arquivo é retirado na mesma tela onde você fez o pedido. Ele fica disponível por tempo limitado, então salve assim que puder.',
                    'Um falso “sua exportação está pronta” é um golpe fácil. Não abra links de um e-mail que você não esperava: entre no aplicativo e confira você mesmo.',
                ]],
                ['Guarde de um jeito que dure', [
                    'Uma cópia única no mesmo celular não é backup. Fotógrafos seguem a regra 3-2-1: três cópias, em dois tipos de armazenamento, uma delas noutro lugar. Para uma conta pessoal pode ser simples: o celular, um HD externo e uma pasta na nuvem.',
                    'O arquivo contém mensagens privadas e dados pessoais. Trate-o como trataria um extrato do banco: não o deixe na pasta de downloads de um computador compartilhado e apague as cópias temporárias.',
                ]],
                ['Com que frequência?', [
                    'Se você publica a trabalho, a cada três meses é razoável, e sempre antes de mudar o nome de usuário, passar a conta a alguém ou desativá-la. Para poupar tempo, peça só o período desde a última exportação e guarde cada uma numa pasta com a data, por exemplo 2026-12.',
                ]],
            ],
            'links' => [['Central de Ajuda do Instagram: acessar e baixar as suas informações', 'https://help.instagram.com/181231772500920']],
        ],

        'permission' => [
            'title' => 'Como Repostar no Instagram com Permissão (com Modelos de Mensagem)',
            'desc' => 'Quando é preciso pedir permissão para repostar uma foto ou um vídeo, mensagens prontas para pedir e como dar o crédito corretamente.',
            'h1' => 'Como repostar o trabalho de outra pessoa com permissão',
            'lead' => 'Escrever “créditos ao autor” não dá o direito de publicar uma foto. Pedir dá, leva dois minutos e é aceito com mais frequência do que se pensa.',
            'sections' => [
                ['De quem é um post?', [
                    'Em regra, de quem tirou a foto ou gravou o vídeo, desde o momento da criação e sem precisar de registro. Publicar num perfil aberto não muda isso. Um post público pode ser visto por todos, o que é diferente de poder ser usado por todos.',
                    'Quem aparece na imagem não é necessariamente o autor. A foto de um casamento normalmente pertence ao fotógrafo, salvo contrato em contrário. E as pessoas retratadas podem ter direitos sobre a própria imagem, sobretudo quando ela serve para anunciar alguma coisa.',
                ]],
                ['Preciso pedir?', [
                    ['table' => [['O que você quer fazer', 'Pedir antes?'], [
                        ['Mandar um post a um amigo pelo botão de compartilhar', 'Não, ele leva ao original'],
                        ['Usar o repost do próprio Instagram ou “adicionar ao Story”', 'Normalmente não: o aplicativo credita o autor, que pode desativar a função'],
                        ['Publicar o arquivo como post no seu perfil', 'Sim'],
                        ['Usar em anúncio, loja ou produto impresso', 'Sim, por escrito e com as condições definidas'],
                        ['Citar um trecho pequeno para comentar ou criticar', 'Depende da lei do seu país'],
                    ]]],
                    'Existem exceções, como o direito de citação, mas mudam de país para país e dependem do caso. Este guia traz informação geral e não é aconselhamento jurídico.',
                ]],
                ['Mensagens para copiar', [
                    'Para um repost simples:',
                    ['quote' => 'Oi, [nome]! Sou [seu nome] e cuido do @[conta], sobre [tema]. Adorei a sua [foto/vídeo] de [assunto]. Posso repostar no nosso perfil no dia [data], marcando você na imagem e na primeira linha? Se preferir que não, sem problema nenhum.'],
                    'Para uso comercial:',
                    ['quote' => 'Oi, [nome]! Trabalho na [empresa]. Gostaríamos de usar a sua foto de [assunto] em [onde: site, anúncios no Instagram, embalagem] durante [período], em [países]. Daríamos o crédito como [crédito] e podemos oferecer [valor]. Se houver interesse, envio um acordo curto por escrito.'],
                    'Diga onde, por quanto tempo e se há pagamento. Pedidos vagos ficam sem resposta porque o autor imagina o pior.',
                ]],
                ['Como dar o crédito', [
                    ['ul' => [
                        'Marque o autor na imagem e cite a conta na primeira linha da legenda, não no fim, depois das hashtags.',
                        'Diga o que a pessoa fez: “Foto de @nome” é mais claro do que um @ solto.',
                        'Não corte assinaturas nem tape marcas d’água.',
                        'Não aplique filtros nem edite sem perguntar. Para muitos autores isso é pior do que ficar sem crédito.',
                        'Guarde uma captura da autorização, com a data.',
                    ]],
                ]],
                ['Sem resposta, ou usaram o seu', [
                    'Silêncio não é um sim. Pode escrever mais uma vez passada uma semana e, depois, procurar outra imagem. Bancos gratuitos como Unsplash, Pexels e Wikimedia Commons têm milhões; leia a licença de cada foto, porque algumas exigem crédito.',
                    'Se publicaram o seu trabalho sem pedir, comece por uma mensagem educada com o link do original: muitos casos são desconhecimento, não má-fé. Se não resolver, a Central de Ajuda do Instagram tem um formulário para denunciar violação de direitos autorais. Guarde os arquivos originais: eles têm a data e são a sua melhor prova.',
                ]],
            ],
        ],

        'security' => [
            'title' => 'Como Proteger a sua Conta do Instagram: Revisão de 15 Minutos',
            'desc' => 'Uma revisão prática da sua conta: senha, autenticação de dois fatores, aplicativos ligados, golpes comuns e o que fazer se a conta for invadida.',
            'h1' => 'Proteja a sua conta do Instagram: uma revisão de 15 minutos',
            'lead' => 'A maior parte das contas roubadas não foi “hackeada” como nos filmes. Alguém digitou a senha numa página falsa. Alguns ajustes tornam esse erro muito menos grave.',
            'sections' => [
                ['A revisão, por ordem de importância', [
                    ['ol' => [
                        'Proteja o e-mail ligado à conta. Quem controla o e-mail consegue redefinir todas as outras senhas.',
                        'Use uma senha longa que não exista em mais nenhum lugar. Um gerenciador de senhas cria e lembra por você.',
                        'Ative a autenticação de dois fatores, de preferência com um aplicativo autenticador. O código por SMS é melhor do que nada, mas um número de telefone pode ser clonado.',
                        'Guarde os códigos de recuperação fora do celular. São eles que salvam se você perder o aparelho.',
                        'Abra a lista de dispositivos conectados e remova os que não reconhece.',
                        'Reveja os aplicativos e sites ligados à conta e remova os que já não usa.',
                    ]],
                    'Quase tudo isso está na Central de Contas, em “Senha e segurança”.',
                ]],
                ['Golpes que funcionam, e por quê', [
                    ['table' => [['A mensagem', 'O truque', 'O que fazer'], [
                        ['“A sua conta será excluída por violação de direitos autorais. Recorra aqui.”', 'Pânico e prazo curto', 'Ver o status da conta dentro do próprio aplicativo'],
                        ['“Você foi escolhido para receber o selo azul.”', 'Vaidade', 'A verificação só começa nas configurações'],
                        ['“Vota em mim? Me manda o código que você receber.”', 'Vem de um amigo cuja conta já foi roubada', 'Nunca passar códigos; ligar para o amigo'],
                        ['“Adoramos o seu perfil, baixe o nosso contrato.”', 'O arquivo traz um vírus', 'Confirmar a empresa pelo site oficial'],
                    ]]],
                    'Todos pedem uma senha, um código ou uma instalação. Nas configurações, o Instagram mostra a lista dos e-mails de segurança que realmente enviou. Se a mensagem não estiver lá, é falsa.',
                ]],
                ['Ferramentas que pedem o seu login', [
                    'Aplicativos que prometem seguidores, mostram “quem visitou o seu perfil” ou baixam conteúdo privado costumam precisar da sua senha. Com ela, agem como se fossem você: seguem pessoas, mandam mensagens, publicam anúncios. São também um motivo frequente de restrições na conta.',
                    'Isso vale para nós também. Nada no SnapInsta.fun pede a sua senha do Instagram. Se um dia você vir uma página com o nosso nome que peça, não é nossa.',
                ]],
                ['Se você já perdeu o acesso', [
                    ['ol' => [
                        'Procure no e-mail uma mensagem do Instagram sobre mudança de endereço. Ela pode trazer um link para desfazer.',
                        'Entre em instagram.com/hacked e siga a recuperação oficial.',
                        'Troque a senha do e-mail, num aparelho de confiança.',
                        'Avise os seus contatos por outro canal, para que não caiam em mensagens enviadas em seu nome.',
                        'Recuperada a conta, repita toda a revisão acima, a começar pelos dispositivos.',
                    ]],
                    'Ignore quem se oferece, em comentários ou mensagens, para recuperar a conta por dinheiro. É um segundo golpe, feito para quem acabou de sofrer o primeiro.',
                ]],
                ['Contas compartilhadas e de empresas', [
                    'Não passe a mesma senha pela equipe toda. Dê acesso a cada pessoa pelas ferramentas de negócios da Meta, com o login dela, e retire esse acesso no dia em que ela sair. Tenha pelo menos duas pessoas de confiança como administradoras, para que um celular perdido não deixe todos do lado de fora.',
                ]],
            ],
            'links' => [['Instagram: ajuda para contas invadidas', 'https://www.instagram.com/hacked/']],
        ],

        'files' => [
            'title' => 'Onde Ficam os Downloads no Android, iPhone e PC, e Como Organizá-los',
            'desc' => 'Encontre fotos e vídeos baixados no Android, iPhone, Windows e Mac, resolva vídeos que não abrem, libere espaço e organize os seus arquivos.',
            'h1' => 'Onde ficam os seus downloads, e como organizá-los',
            'lead' => 'O arquivo foi salvo, mas não aparece na galeria. Quase sempre está apenas noutra pasta, e leva menos de um minuto colocá-lo no lugar certo.',
            'sections' => [
                ['Encontre o arquivo', [
                    ['table' => [['Aparelho', 'Onde está', 'Como levar para a galeria'], [
                        ['Android', 'Aplicativo de arquivos (Files do Google ou Meus Arquivos) → Downloads', 'Em geral aparece sozinho, num álbum chamado Download'],
                        ['iPhone e iPad', 'Aplicativo Arquivos → Downloads', 'Abrir → Compartilhar → Salvar Vídeo ou Salvar Imagem'],
                        ['Windows', 'Pasta Downloads no Explorador de Arquivos', 'Mover para Imagens ou Vídeos'],
                        ['Mac', 'Pasta Downloads, também no Dock', 'Arrastar para o aplicativo Fotos'],
                    ]]],
                    'No iPhone, a pasta Downloads pode estar no iCloud Drive ou no próprio aparelho. Se encontrar uma vazia, volte a “Explorar” e abra a outra. O local é escolhido nos Ajustes, na opção “Downloads” do Safari.',
                ]],
                ['O vídeo não abre', [
                    ['ul' => [
                        'Veja o tamanho. Um vídeo com poucos kilobytes não é um vídeo: o download foi interrompido. Repita com uma conexão estável.',
                        'Se há som mas não há imagem, o reprodutor pode não suportar o formato. O VLC é grátis e abre quase tudo.',
                        'Se o arquivo não tem extensão, renomeie para terminar em .mp4 nos vídeos ou .jpg nas fotos.',
                        'Se a galeria mostra um quadrado cinza, espere: as miniaturas são geradas em segundo plano.',
                    ]],
                ]],
                ['Nomes que você vai entender daqui a dois anos', [
                    'Um arquivo chamado “video(14).mp4” está perdido assim que é salvo. Comece pela data, na ordem ano-mês-dia, e depois o assunto: “2026-12-27_bolo-de-cenoura_final.mp4”. Assim, a ordem alfabética também é a cronológica, em qualquer sistema.',
                    'Se a foto é de outra pessoa e você tem autorização para usá-la, ponha o nome do autor no arquivo. Meses depois, será a única pista de quem creditar.',
                ]],
                ['Pastas: quanto menos, melhor', [
                    'Três bastam para a maioria: “Meu trabalho”, com os originais; “Referências”, com o que guardou para estudar; e “Para apagar”, que você esvazia no fim do mês. Árvores complicadas de subpastas são abandonadas em uma semana.',
                    'Quem cria conteúdo ganha com uma pasta por publicação: vídeo original, versão editada, capa e legenda num arquivo de texto. Quando quiser reaproveitar, está tudo junto.',
                ]],
                ['Libere espaço sem se arrepender', [
                    ['ol' => [
                        'Ordene os arquivos por tamanho. Meia dúzia de vídeos longos costuma ocupar mais do que milhares de fotos.',
                        'Procure duplicados. O Google Fotos, o Files do Google e o aplicativo Fotos do iPhone têm ferramentas para isso.',
                        'Copie o que importa para um HD ou para a nuvem e abra dois ou três arquivos da cópia, para ter certeza de que funcionam.',
                        'Só então apague do celular e esvazie a lixeira, que guarda os arquivos por cerca de 30 dias.',
                    ]],
                    'Lembre-se de que sincronizar não é fazer backup. Se a galeria está sincronizada com a nuvem, apagar uma foto no celular normalmente também a apaga lá.',
                ]],
            ],
        ],

        'alttext' => [
            'title' => 'Posts Acessíveis no Instagram: Texto Alternativo, Legendas e Contraste',
            'desc' => 'Como escrever texto alternativo no Instagram, pôr legendas nos Reels e criar artes legíveis, com exemplos de antes e depois.',
            'h1' => 'Posts acessíveis no Instagram: texto alternativo, legendas e contraste',
            'lead' => 'Parte dos seus seguidores ouve as suas fotos em vez de as ver, e muitos assistem aos vídeos sem som. Um post acessível serve a todos e custa só mais uns minutos.',
            'sections' => [
                ['O que é o texto alternativo', [
                    'É uma descrição da imagem, lida em voz alta pelos leitores de tela que pessoas cegas ou com baixa visão usam. Não aparece no post. Se você não escrever, o Instagram pode gerar uma automática, do tipo “pode ser uma imagem de uma pessoa e comida”, que diz muito pouco.',
                ]],
                ['Como adicionar', [
                    ['ol' => [
                        'Antes de publicar, na tela da legenda, procure as configurações de acessibilidade ou avançadas e escolha “Escrever texto alternativo”.',
                        'Num carrossel, escreva uma descrição para cada imagem.',
                        'Num post já publicado, abra o menu, escolha “Editar” e depois a opção de editar o texto alternativo na imagem.',
                    ]],
                    'Os nomes dos menus mudam de vez em quando, mas a opção existe para posts novos e antigos.',
                ]],
                ['Escreva uma boa descrição', [
                    'Imagine que está descrevendo a foto a um amigo pelo telefone. Diga o que importa e deixe o resto. Uma ou duas frases bastam.',
                    ['table' => [['Em vez de', 'Escreva'], [
                        ['Foto', 'Bolo de chocolate cortado ao meio, com recheio de framboesa escorrendo no prato.'],
                        ['Eu na praia!!', 'Ana ri e segura o chapéu de palha numa praia com muito vento.'],
                        ['bolo receita bolo fácil melhor bolo', 'Tigela com farinha, dois ovos e um batedor sobre uma mesa de madeira.'],
                        ['Promoção', 'Cartaz: 20% de desconto em todas as plantas, sábado, das 9h às 13h.'],
                    ]]],
                    'Se a imagem tem texto, esse texto entra na descrição. Não é preciso começar por “imagem de”, porque o leitor de tela já avisa. E não encha de palavras-chave: fica cansativo para quem ouve.',
                ]],
                ['Legendas em Reels e Stories', [
                    'Muita gente assiste sem som: no ônibus, no trabalho, ao lado de uma criança dormindo. A figurinha de legendas transcreve a fala automaticamente. Leia sempre o resultado, porque é em nomes, números e sotaques que ela mais erra.',
                    ['ul' => [
                        'No máximo duas linhas de cada vez.',
                        'Texto branco sobre uma faixa escura semitransparente lê-se em qualquer fundo.',
                        'Longe da base da tela, onde ficam os botões do aplicativo.',
                        'Indique os sons que contam: [campainha], [aplausos].',
                    ]],
                ]],
                ['Contraste, cor e movimento', [
                    'Cinza-claro sobre branco é elegante no editor e desaparece no celular ao sol. As diretrizes internacionais de acessibilidade (WCAG) pedem contraste mínimo de 4,5 para 1 em texto normal, e há verificadores grátis que fazem a conta.',
                    'Não use só a cor para informar. Numa arte de “certo e errado”, junte um visto e um xis ao verde e ao vermelho. E evite piscadas rápidas: mais de três por segundo podem provocar crises em quem tem epilepsia fotossensível.',
                ]],
                ['Pequenos hábitos', [
                    ['ul' => [
                        'Maiúscula em cada palavra da hashtag: #ComidaDeRua é lida corretamente, #comidaderua talvez não.',
                        'Emojis no fim da frase, não no lugar de palavras. Cada um é lido pelo nome.',
                        'Ao publicar um cartaz, repita data, hora e local na legenda.',
                    ]],
                ]],
            ],
        ],
    ],
];
