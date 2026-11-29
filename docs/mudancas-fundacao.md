# O que mudou com a fundação (T0)

O T0 prepara o código para que cada um refatore o seu módulo do mesmo jeito, sem mudar nenhuma tela. Também não troca bibliotecas nem versões: parte do sistema que o João já atualizou para Laravel 13, PHP 8.5 e MySQL 8.4, e essa atualização tem documento próprio.

Quando algo dava errado, como um livro que não existe, o sistema respondia como se o servidor tivesse quebrado, e a mensagem só aparecia porque o modo de depuração fica ligado. Agora existem erros próprios do sistema, um para "não encontrado" e outro para "regra de negócio não permite", que devolvem o código certo e só a mensagem. Cada um troca os erros do seu módulo no próprio PR. Por isso a depuração continua ligada por enquanto. Sem ela, as telas mostrariam "Server Error" nos nove erros antigos que ainda restam.

Antes, várias telas criavam um controller inteiro só para buscar três listas (categorias de livro, cursos e categorias de estudante), e as três consultas rodavam sempre, mesmo quando a tela usava uma só. Agora existe um lugar só para isso, a classe `ReferenceLists`, e cada tela recebe apenas as listas que usa, com os mesmos nomes e na mesma ordem de antes.

No JavaScript, a leitura das mensagens de erro usava `eval`, que executa como código o texto que vem do servidor. Trocamos por uma leitura comum de JSON. Também criamos em `script.common.js` uma função para as chamadas AJAX, que deixa o bloco meio transparente enquanto espera e mostra o alerta de erro, coisa que hoje cada tela repete. Nenhuma tela usa ainda. Saiu também uma tag de script vazia que ia em todas as páginas.

O teste de exemplo, que não testava nada, deu lugar a testes das partes novas. Os testes antigos continuam iguais e passando.
