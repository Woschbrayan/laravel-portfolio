<?php

return [
    'inventory-manager' => [
        'name' => 'Inventory Manager',
        'summary' => 'Controle de estoque em que todo saldo vem de um histórico que só cresce.',
        'image' => 'Página inicial com os produtos a repor e as últimas movimentações',
        'problem' => 'Uma planilha de estoque mostra um número, mas não como se chegou a ele. Duas pessoas podem tirar o último item ao mesmo tempo, e uma integração que repete o envio pode descontá-lo duas vezes.',
        'solution' => 'Entradas, saídas e contagens vão para um histórico permanente, pelas telas ou por uma API. Gestores recebem relatórios e um e-mail diário com o que está acabando.',
        'decisions' => [
            'Uma única classe registra toda movimentação. Ela trava o produto, confere o saldo e grava a movimentação e o novo saldo juntos.',
            'As chamadas da API levam uma chave única: repetir o envio devolve a primeira movimentação em vez de gravar outra.',
            'Testei a trava com 20 saídas simultâneas de um produto com 10 unidades: 10 foram aceitas e 10 recusadas.',
        ],
        'limits' => 'Um só depósito, apenas unidades inteiras, e valor do estoque pelo custo atual, não pelo custo médio.',
    ],
    'whatsapp-dashboard' => [
        'name' => 'WhatsApp Dashboard',
        'summary' => 'Conecta números de WhatsApp por QR Code e envia mensagens por uma API externa.',
        'image' => 'Painel com o estado de cada conexão de WhatsApp',
        'problem' => 'Equipes com vários números precisam ver quais estão conectados e enviar mensagens sem chamar a API na mão.',
        'solution' => 'Administradores cuidam de usuários e conexões; operadores consultam contatos e enviam textos, mídias e documentos.',
        'decisions' => [
            'O sistema depende de uma interface com duas versões: a API real e uma demonstração com dados fictícios, para qualquer pessoa testar sem um celular.',
            'Uma falha da API aparece como falha. Nunca vira uma lista vazia nem uma mensagem dada como enviada.',
        ],
        'limits' => 'Usa o Baileys, que não é um produto oficial da Meta. Para usos críticos, a plataforma oficial é a melhor escolha.',
    ],
    'fleet-app' => [
        'name' => 'Fleet Management App',
        'summary' => 'Aplicativo para motoristas, oficinas e gestores cuidarem de vistorias e consertos de veículos.',
        'image' => 'Quatro telas de celular do aplicativo de frota',
        'problem' => 'Vistorias, orçamentos e aprovações passam por pessoas que quase nunca estão em uma mesa.',
        'solution' => 'Cada um dos quatro perfis vê as próprias tarefas: motoristas preenchem vistorias, oficinas enviam orçamentos, gestores aprovam.',
        'decisions' => [
            'Um toque duplo não envia o formulário duas vezes, e a aprovação pede confirmação mostrando o total.',
            'As mensagens de erro separam a recusa do servidor da falta de conexão.',
            'O modo de demonstração usa as mesmas telas e troca só a parte que conversa com o servidor.',
        ],
        'limits' => 'Precisa de conexão: ainda não guarda envios para depois.',
    ],
    'fiscal-os' => [
        'name' => 'FiscalOS',
        'summary' => 'Lê arquivos fiscais e estima o efeito de excluir o ICMS da base de PIS e COFINS.',
        'image' => 'Página de auditoria comparando a receita com a base de cálculo',
        'problem' => 'Conferir se o ICMS ficou na base de PIS e COFINS exige comparar milhares de linhas de dois formatos diferentes de arquivo do governo.',
        'solution' => 'Lê os arquivos, soma por mês, filial e operação, aponta onde os números divergem e exporta em CSV, Excel e PDF.',
        'decisions' => [
            'O leiaute de alguns registros mudou com os anos, então a auditoria identifica cada versão antes de ler os campos.',
            'As regras de leitura têm testes com pequenos arquivos fictícios, porque uma coluna deslocada gera um número plausível, mas errado.',
        ],
        'limits' => 'Os resultados são estimativas para apoiar a revisão de um contador, não uma orientação fiscal.',
    ],
    'video-library' => [
        'name' => 'Video Library',
        'summary' => 'Catálogo de vídeos com busca, API documentada e dois níveis de acesso.',
        'image' => 'Catálogo de vídeos com busca e filtro por categoria',
        'problem' => 'Links de vídeos úteis se perdem em conversas, sem categoria e sem busca.',
        'solution' => 'As pessoas buscam, filtram e assistem na mesma página. Administradores também cuidam dos usuários.',
        'decisions' => [
            'Os mesmos esquemas validam os pedidos, definem as respostas e geram a documentação da API, então os três não se desencontram.',
            'O player do YouTube só carrega depois de um clique, o que deixa a página leve e evita rastreamento por padrão.',
        ],
        'limits' => 'Qualquer pessoa com login edita o catálogo, e ainda não há recuperação de senha.',
    ],
    'domain-manager' => [
        'name' => 'Domain Manager',
        'summary' => 'Acompanha domínios por empresa e avisa antes do vencimento.',
        'image' => 'Painel com os domínios que vencem em breve',
        'problem' => 'Um domínio vencido derruba o site e o e-mail da empresa, e o aviso do registrador muitas vezes vai para quem já saiu.',
        'solution' => 'Uma lista por empresa e data de vencimento, com lembretes por e-mail 30, 7 e 1 dia antes, e no próprio dia.',
        'decisions' => [
            'Tem poucas peças de propósito: páginas geradas no servidor, SQLite e um comando agendado.',
        ],
        'limits' => 'As datas são digitadas; o sistema não consulta o registrador.',
    ],
];
