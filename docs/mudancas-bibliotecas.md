# O que mudou nas bibliotecas do front (M2)

O M2 atualiza as bibliotecas JavaScript que as telas carregam e fecha uma brecha nos templates, sem mudar nada do que aparece na tela.

O jQuery foi do 1.9.1, de 2013, para o 3.8.0. O alvo era o 4.1.0, mas o JavaScript do Bootstrap 2.2.2 usa uma função que o jQuery 4 removeu, justo no menu que se abre em tela estreita. Daria para usar o 4.1.0 com o jQuery Migrate, um arquivo extra que repõe o que foi removido e enche o console de avisos. O 3.8.0 roda o Bootstrap sozinho, então ficamos com ele. Uma coisa quebrava nas duas versões: o menu do usuário no topo, porque o link dele aponta para `#` e o jQuery novo não aceita isso como seletor. Bastou dizer ao Bootstrap qual item abrir, com um atributo no próprio link.

O Underscore foi do 1.8.3 para o 1.13.8, que corrige uma falha conhecida no `_.template`. O jQuery UI saiu: estava em todas as páginas, mas nenhuma tela usava. No `script.logs.js`, o `jQuery.parseJSON` virou `JSON.parse`, que faz a mesma coisa.

Nos templates, `<%= %>` coloca o valor na página como HTML. Assim, um livro com `<b>teste</b>` no título aparecia em negrito, e um título com um script seria executado. Agora quase todos usam `<%- %>`, que mostra o texto como texto. Só ficou `<%=` na disponibilidade da busca de livros, onde o próprio JavaScript monta o botão verde ou vermelho.

Ficaram de fora o Bootstrap 2.2.2 e o Font Awesome 3.0.2, porque subir de versão muda o markup e o visual. Os dois vão para o plano de atualização, junto com o jQuery 4, que só faz sentido depois do Bootstrap novo.
