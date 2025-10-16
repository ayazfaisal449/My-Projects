<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Solicitação de Serviço</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
            color: #555;
        }
        .supplier-info {
            background-color: #f8f9fa;
            border-left: 4px solid #28a745;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .supplier-name {
            font-size: 20px;
            font-weight: 600;
            color: #28a745;
            margin: 0 0 15px 0;
        }
        .services-section {
            margin: 25px 0;
        }
        .service-item {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 15px 0;
        }
        .service-name {
            font-size: 18px;
            font-weight: 600;
            color: #28a745;
            margin-bottom: 15px;
        }
        .service-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 10px 0;
        }
        .service-detail {
            background-color: white;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }
        .service-detail-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .service-detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }
        .billing-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .billing-title {
            font-size: 16px;
            font-weight: 600;
            color: #856404;
            margin-bottom: 10px;
        }
        .billing-text {
            font-size: 14px;
            color: #856404;
            margin: 5px 0;
        }
        .signature {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
        }
        .signature-text {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }
        .signature-name {
            font-size: 16px;
            font-weight: 600;
            color: #28a745;
            margin: 10px 0 5px 0;
        }
        .company-name {
            font-size: 18px;
            font-weight: 700;
            color: #28a745;
            margin: 5px 0;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer a {
            color: #28a745;
            text-decoration: none;
            font-weight: 600;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 0;
            }
            .service-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🚌 Solicitação de Serviço</h1>
            <p>Brasil Planet - Sistema de Reservas</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                <p>Bom dia,</p>
                <p>Estou solicitando os seguintes serviços:</p>
            </div>
            
            <div class="supplier-info">
                <div class="supplier-name">{{ $service->supplier?->user?->name ?? 'Supplier' }}</div>
            </div>
            
            @if(count($selectedServices) > 0)
            <div class="services-section">
                <h3 style="color: #28a745; margin-bottom: 20px;">🎯 Serviços Solicitados</h3>
                @foreach($selectedServices as $index => $serviceItem)
                <div class="service-item">
                    <div class="service-name">{{ $serviceItem['name'] }}</div>
                    
                    <div class="service-details">
                        @if($serviceItem['date'])
                        <div class="service-detail">
                            <div class="service-detail-label">Data</div>
                            <div class="service-detail-value">{{ \Carbon\Carbon::parse($serviceItem['date'])->format('d/m/Y') }}</div>
                        </div>
                        @endif
                        @if($serviceItem['time'])
                        <div class="service-detail">
                            <div class="service-detail-label">Horário</div>
                            <div class="service-detail-value">{{ $serviceItem['time'] }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
            
            <div class="billing-info">
                <div class="billing-title">💰 Informações de Faturamento</div>
                <div class="billing-text">Favor faturar somente diárias para:</div>
                <div class="billing-text"><strong>BRASIL PLANET OPERADORA LTDA</strong></div>
                <div class="billing-text"><strong>CNPJ: 44.587.176/0001-67</strong></div>
                <div class="billing-text">Garantimos no show.</div>
            </div>
            
            <div class="signature">
                <div class="signature-text">Aguardo retorno.</div>
                <div class="signature-text">Atenciosamente,</div>
                <div class="signature-name">{{ auth()->user()->name ?? 'Brasil Planet Staff' }}</div>
                <div class="company-name">Brasil Planet</div>
            </div>
        </div>
        
        <div class="footer">
            <p>
                <a href="{{ config('app.url') }}" target="_blank">Brasil Planet</a> - 
                Sistema de Gestão de Reservas
            </p>
            <p style="font-size: 12px; color: #666; margin-top: 10px;">
                Este email foi enviado automaticamente pelo sistema Brasil Planet
            </p>
        </div>
    </div>
</body>
</html>
