# Arthur Hoffmann 
def buscar_equipamento(equipamentos, nome_busca):
    """Procura o equipamento na lista ignorando maiúsculas e minúsculas.
    Retorna o índice correspondente se encontrar, ou -1 se não existir."""
    nome_normalizado = nome_busca.strip().lower() #aqui procura o nome do equipamento na lista ignorando maiusuculas e minusculas
    for i in range(len(equipamentos)):
        if equipamentos[i].strip().lower() == nome_normalizado:
            return i
    return -1 #retorna -1 se nao encontrar o equipamento na lista


def menu():
    print("\n" + "=" * 55)
    print("CONTROLE DE EQUIPAMENTOS")
    print("=" * 55)
    print("1 - cadastrar Equipamentos")
    print("2 - Listar inventário")
    print("3 - registrar empréstimo (saída)")
    print("4 - registrar devolução (entrada)")
    print("5 - excluir equipamento")
    print("6 - sair")
    print("-" * 55)
    return input("Escolha uma opção: ").strip()


def cadastrar(equipamentos, quantidades, valores):
    print("\n--- CADASTRAR EQUIPAMENTOS ---")
    print(" 'fim' para encerrar o cadastro")

    while True:
        nome = input("\nNome do equipamento: ").strip()

        if nome.upper() == "FIM":
            print("cadastro encerrado.")
            break

        if nome == "":
            print("ERRO: O nome do equipamento não pode ficar vazio.")
            continue

        if buscar_equipamento(equipamentos, nome) != -1:
            print(f"Aviso: O equipamento '{nome}' já está cadastrado no sistema.")
            continue

        while True:
            try:
                qtd = int(input("Quantidade inicial em estoque: "))
                if qtd <= 0:
                    print("ERRO: A quantidade inicial deve ser maior que zero.")
                else:
                    break
            except ValueError:
                print("ERRO: Entrada inválida. Digite um número inteiro.")

        while True:
            try:
                valor = float(input("Valor unitário (R$): ").replace(",", "."))
                if valor <= 0:
                    print("ERRO: O valor unitário deve ser maior que zero.")
                else:
                    break
            except ValueError:
                print("ERRO: Entrada inválida. Digite um valor numérico (ex: 250.00).")

        equipamentos.append(nome)
        quantidades.append(qtd)
        valores.append(valor)
        print(f"Equipamento '{nome}' cadastrado com sucesso!")


def listar(equipamentos, quantidades, valores):
    print("\n" + "-" * 72)
    print(f"{'EQUIPAMENTO':<25} | {'QTD':>6} | {'VALOR UNIT.':>15} | {'VALOR TOTAL':>17}")
    print("-" * 72)

    if len(equipamentos) == 0:
        print("nenhum equipamento cadastrado no inventário.")
        print("-" * 72)
        return

    total_unidades = 0
    valor_total_inventario = 0.0

    for i in range(len(equipamentos)):
        subtotal = quantidades[i] * valores[i]
        total_unidades += quantidades[i]
        valor_total_inventario += subtotal

        print(
            f"{equipamentos[i]:<25} | "
            f"{quantidades[i]:>6} | "
            f"R$ {valores[i]:>12.2f} | "
            f"R$ {subtotal:>14.2f}"
        )

    print("-" * 72)
    print(f"Total de unidades em estoque: {total_unidades}")
    print(f"Valor total acumulado do inventário: R$ {valor_total_inventario:.2f}")
    print("-" * 72)


def emprestar(equipamentos, quantidades, valores):
    print("\n--- REGISTRAR EMPRÉSTIMO (SAÍDA) ---")
    if len(equipamentos) == 0:
        print("O inventário está vazio. Não há equipamentos disponíveis.")
        return

    listar(equipamentos, quantidades, valores)

    nome = input("Informe o nome do equipamento a emprestar: ").strip()
    indice = buscar_equipamento(equipamentos, nome)

    if indice == -1:
        print(f"Erro: O equipamento '{nome}' não foi encontrado no inventário.")
        return

    try:
        qtd_emprestimo = int(input(f"Quantidade de '{equipamentos[indice]}' para empréstimo: "))
    except ValueError:
        print("ERRO: Entrada inválida. Digite um número inteiro.")
        return

    if qtd_emprestimo <= 0:
        print("ERRO: A quantidade solicitada deve ser maior que zero.")
    elif qtd_emprestimo > quantidades[indice]:
        print(
            f"ERRO: Empréstimo negado! Estoque insuficiente para '{equipamentos[indice]}'. "
            f"Saldo disponível: {quantidades[indice]} unidade(s)."
        )
    else:
        quantidades[indice] -= qtd_emprestimo
        print(
            f"ERRO: Empréstimo de {qtd_emprestimo} unidade(s) de '{equipamentos[indice]}' "
            f"confirmado! Saldo restante: {quantidades[indice]}."
        )


def devolver(equipamentos, quantidades, valores):
    print("\n--- REGISTRAR DEVOLUÇÃO (ENTRADA) ---")
    if len(equipamentos) == 0:
        print("O inventário está vazio. Nenhum equipamento cadastrado.")
        return

    listar(equipamentos, quantidades, valores)

    nome = input("Informe o nome do equipamento devolvido: ").strip()
    indice = buscar_equipamento(equipamentos, nome)

    if indice == -1:
        print(f"ERRO: O equipamento '{nome}' não foi encontrado no inventário.")
        return

    try:
        qtd_devolucao = int(input(f"Quantidade de '{equipamentos[indice]}' devolvida: "))
    except ValueError:
        print("ERRO: Entrada inválida. Digite um número inteiro.")
        return

    if qtd_devolucao <= 0:
        print("ERRO: A quantidade devolvida deve ser maior que zero.")
    else:
        quantidades[indice] += qtd_devolucao
        print(
            f"ERRO: Devolução de {qtd_devolucao} unidade(s) de '{equipamentos[indice]}' "
            f"registrada! Novo saldo: {quantidades[indice]}."
        )


def excluir(equipamentos, quantidades, valores):
    print("\n--- EXCLUIR EQUIPAMENTO ---")
    if len(equipamentos) == 0:
        print("O inventário está vazio. Não há equipamentos para excluir.")
        input("\nPressione [ENTER] para prosseguir...")
        return

    listar(equipamentos, quantidades, valores)

    nome = input("Informe o nome do equipamento a ser removido: ").strip()
    indice = buscar_equipamento(equipamentos, nome)

    if indice == -1:
        print(f"Erro: O equipamento '{nome}' não foi encontrado no inventário.")
        input("\nPressione [ENTER] para prosseguir...")
        return

    equipamento_removido = equipamentos.pop(indice)
    quantidades.pop(indice)
    valores.pop(indice)

    print(f"Equipamento '{equipamento_removido}' removido com sucesso!")
    input("\nPressione [ENTER] para prosseguir...")


def main():
    # Listas paralelas iniciais definidas no enunciado
    equipamentos = ['Notebook', 'Multimetro']
    quantidades = [8, 15]
    valores = [3200.00, 180.00]

    while True:
        opcao = menu()

        if opcao == "1":
            cadastrar(equipamentos, quantidades, valores)
        elif opcao == "2":
            listar(equipamentos, quantidades, valores)
        elif opcao == "3":
            emprestar(equipamentos, quantidades, valores)
        elif opcao == "4":
            devolver(equipamentos, quantidades, valores)
        elif opcao == "5":
            excluir(equipamentos, quantidades, valores)
        elif opcao == "6":
            print("\nEncerrando o sistema do LabMaker UniSenac. Até logo!")
            break
        else:
            print("\nOpção inválida! Digite um número de 1 a 6.")


if __name__ == "__main__":
    main()