<p align="center">
  <img src="./.github/estrutura-de-dados-banner.svg" width="100%" alt="Estrutura de Dados — Listas, árvores e grafos em C, PHP e Java">
</p>

<p align="center">
  <a href="https://github.com/carlos0ff/estrutura_de_dados/stargazers"><img src="https://img.shields.io/github/stars/carlos0ff/estrutura_de_dados?style=for-the-badge&labelColor=1f2328&label=stars&logo=github&logoColor=white&color=e3b341" alt="stars"></a>
  <a href="https://github.com/carlos0ff/estrutura_de_dados/network/members"><img src="https://img.shields.io/github/forks/carlos0ff/estrutura_de_dados?style=for-the-badge&labelColor=1f2328&label=forks&logo=git&logoColor=F05032&color=2f81f7" alt="forks"></a>
  <a href="https://github.com/carlos0ff/estrutura_de_dados/issues"><img src="https://img.shields.io/github/issues/carlos0ff/estrutura_de_dados?style=for-the-badge&labelColor=1f2328&label=issues&logo=github&logoColor=white&color=3fb950" alt="issues"></a>
  <a href="./LICENSE"><img src="https://img.shields.io/badge/License-MIT-f0883e?style=for-the-badge&labelColor=1f2328&logo=opensourceinitiative&logoColor=42b66b" alt="Licença MIT"></a>
  <img src="https://img.shields.io/badge/Linguagens-C%20%C2%B7%20PHP%20%C2%B7%20Java-236780?style=for-the-badge&labelColor=1f2328&logo=c" alt="C, PHP e Java">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/C-335d91?style=for-the-badge&logo=c&logoColor=white" alt="C">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Java-d97200?style=for-the-badge&logo=openjdk&logoColor=white" alt="Java">
  <img src="https://img.shields.io/badge/Git-df4127?style=for-the-badge&logo=git&logoColor=white" alt="Git">
</p>

<p align="center">
  <a href="#busca-binária">Busca binária</a> ·
  <a href="#trilha-de-estudos">Trilha de estudos</a> ·
  <a href="#contribuições">Contribuições</a> ·
  <a href="#licença">Licença</a> ·
  <a href="#autor">Autor</a>
</p>

Material de estudo das disciplinas **Estrutura de Dados I e II** do 4º período de Ciência da Computação, sob orientação do professor [Edkallenn Lima](https://www.linkedin.com/in/edkallenn/). O repositório reúne exercícios em C, PHP e Java em diferentes etapas de desenvolvimento.

> **Uso de IA** — Desenvolvo o código do projeto sem IA. Usei IA para criar as imagens e editar este README.

## Busca binária

Comece pelas [notas sobre busca binária](./algoritmos/busca/docs/BinarySearch.md) e compare os arquivos de [C](./algoritmos/busca/c/busca_binaria.c) e [PHP](./algoritmos/busca/php/busca_binaria.php). As funções ainda estão em aberto. O exercício é localizar um valor em um vetor ordenado, descartando metade do intervalo a cada comparação.

Use índices a partir de zero e retorne `-1` quando o valor não estiver presente. Estes são resultados esperados para conferir sua implementação.

| Vetor | Alvo | Resultado |
| --- | ---: | ---: |
| `[2, 4, 6, 8, 10]` | 6 | 2 |
| `[2, 4, 6, 8, 10]` | 2 | 0 |
| `[2, 4, 6, 8, 10]` | 10 | 4 |
| `[2, 4, 6, 8, 10]` | 7 | -1 |
| `[]` | 7 | -1 |

## Trilha de estudos

| Tema | Pergunta para orientar a prática |
| --- | --- |
| [Busca](./algoritmos/busca) | Como a ordenação dos dados muda a estratégia de busca? |
| [Divisão e conquista](./algoritmos/divisao_e_conquista) | Qual é o caso base e como combinar os resultados parciais? |
| [Algoritmos gulosos](./algoritmos/gulosos) | Quando uma escolha local leva à melhor solução global? |
| [Ordenação](./algoritmos/ordenacao) | Como o número de comparações varia com a ordem inicial dos dados? |

><strong><a href="https://www.linkedin.com/in/edkallenn/" target="_blank">Edkallenn Lima</a></strong>, além de excelente professor, é também o meu policial e sogrinho favorito

## Contribuições

Faça um fork e crie uma branch para a alteração. No pull request, indique o algoritmo, a linguagem e um caso de teste com a entrada e a saída esperada.

## Licença

Distribuído sob a licença [MIT](./LICENSE).

## Autor

| [<img src="https://avatars.githubusercontent.com/u/49466705?s=115" width="115" /><br /><sub>@carlos0ff</sub>](https://github.com/carlos0ff) |
|:-:|

