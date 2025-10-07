<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Inadimplentes</title>
    <style>
        /* Estilo geral da página */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* Container principal para centralizar o conteúdo */
        .container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            margin-top: 0;
        }

        /* Estilo da tabela */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        /* Estilo do cabeçalho da tabela */
        th {
            background-color: #34495e;
            color: #ffffff;
            font-weight: 600;
            padding: 15px;
            text-align: left;
        }
        
        /* Estilo das células e linhas */
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #dddddd;
            vertical-align: middle;
        }

        /* Efeito de "zebra" para melhor legibilidade */
        tbody tr:nth-of-type(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #ecf0f1;
        }
        
        /* Mensagem para quando não há dados */
        .no-data {
            text-align: center;
            padding: 40px;
            font-style: italic;
            color: #7f8c8d;
        }

        /* Estilo para o status */
        .status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: bold;
            color: white;
            text-transform: capitalize;
        }
        .status.pendente { background-color: #f39c12; }
        .status.pago { background-color: #2ecc71; }
        .status.negociando { background-color: #3498db; }

    </style>
</head>
<body>

    <div class="container">
        <h1>Dashboard de Inadimplentes</h1>

        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Dívida (R$)</th>
                    <th>Status</th>
                    <th>Envios</th>
                    <th>Respostas</th>
                    <th>Pagamentos (R$)</th>
                    <th>Registrado em</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Verifica se a variável $inadimplentes existe e não está vazia
                if (!empty($inadimplentes)):
                    // Itera sobre cada objeto Inadimplente
                    foreach ($inadimplentes as $item):
                ?>
                        <tr>
                            <td><?= htmlspecialchars($item->nome) ?></td>

                            <td><?= htmlspecialchars($item->telefone ?? 'N/A') ?></td>
                            
                            <td><?= number_format($item->divida ?? 0, 2, ',', '.') ?></td>

                            <td>
                                <span class="status <?= htmlspecialchars(strtolower($item->status ?? '')) ?>">
                                    <?= htmlspecialchars($item->status ?? 'Indefinido') ?>
                                </span>
                            </td>

                            <td><?= htmlspecialchars($item->envios ?? 0) ?></td>
                            <td><?= htmlspecialchars($item->respostas ?? 0) ?></td>
                            <td><?= number_format($item->pagamentos ?? 0, 2, ',', '.') ?></td>
                            
                            <td><?= (new DateTime($item->created_at))->format('d/m/Y H:i') ?></td>
                        </tr>
                <?php
                    endforeach;
                else:
                ?>
                    <tr>
                        <td colspan="8" class="no-data">Nenhum inadimplente encontrado para este usuário.</td>
                    </tr>
                <?php
                endif;
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>