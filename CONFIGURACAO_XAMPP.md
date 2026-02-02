# Configuração do XAMPP para o Sistema Financeiro

## Passo 1: Editar o arquivo httpd-vhosts.conf

1. Abra o arquivo de configuração do Apache:
   ```
   C:\xampp\apache\conf\extra\httpd-vhosts.conf
   ```

2. Adicione o seguinte código no final do arquivo:

```apache
<VirtualHost *:80>
    ServerName sistema-financeiro.local
    DocumentRoot "C:/Users/edson/Desktop/sistema-financeiro/public"
    
    <Directory "C:/Users/edson/Desktop/sistema-financeiro/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog "C:/xampp/apache/logs/sistema-financeiro-error.log"
    CustomLog "C:/xampp/apache/logs/sistema-financeiro-access.log" common
</VirtualHost>
```

**Importante:** 
- Use barras normais `/` ou barras invertidas duplas `\\` no caminho
- Certifique-se de que o caminho está correto

## Passo 2: Editar o arquivo hosts do Windows

1. Abra o Bloco de Notas como Administrador:
   - Clique com botão direito no Bloco de Notas
   - Selecione "Executar como administrador"

2. Abra o arquivo hosts:
   - Vá em: Arquivo > Abrir
   - Navegue até: `C:\Windows\System32\drivers\etc\`
   - Selecione "Todos os arquivos" no filtro
   - Abra o arquivo `hosts`

3. Adicione esta linha no final do arquivo:
   ```
   127.0.0.1    sistema-financeiro.local
   ```

4. Salve o arquivo

## Passo 3: Habilitar Virtual Hosts no Apache

1. Abra o arquivo principal do Apache:
   ```
   C:\xampp\apache\conf\httpd.conf
   ```

2. Procure pela linha (geralmente por volta da linha 500):
   ```apache
   #Include conf/extra/httpd-vhosts.conf
   ```

3. Remova o `#` para descomentar:
   ```apache
   Include conf/extra/httpd-vhosts.conf
   ```

4. Salve o arquivo

## Passo 4: Reiniciar o Apache

1. Abra o XAMPP Control Panel
2. Pare o Apache (se estiver rodando)
3. Inicie o Apache novamente

## Passo 5: Acessar o projeto

Abra o navegador e acesse:
```
http://sistema-financeiro.local
```

ou

```
http://sistema-financeiro.local/login
```

## Solução de Problemas

### Se não funcionar, verifique:

1. **Permissões da pasta:**
   - Certifique-se de que o Apache tem permissão para ler a pasta do projeto

2. **Caminho do DocumentRoot:**
   - Verifique se o caminho está correto no httpd-vhosts.conf
   - Use o caminho completo: `C:/Users/edson/Desktop/sistema-financeiro/public`

3. **Arquivo .htaccess:**
   - Certifique-se de que o arquivo `public/.htaccess` existe
   - O Laravel já cria este arquivo automaticamente

4. **Logs de erro:**
   - Verifique os logs em: `C:\xampp\apache\logs\error.log`
   - E também: `C:\xampp\apache\logs\sistema-financeiro-error.log`

5. **Teste se o Apache está lendo o Virtual Host:**
   - No XAMPP Control Panel, clique em "Config" do Apache
   - Selecione "Test Configuration"
   - Deve aparecer "Syntax OK"

## Alternativa: Usar localhost diretamente

Se preferir não usar Virtual Host, você pode acessar diretamente:
```
http://localhost/sistema-financeiro/public
```

Mas precisará ajustar o DocumentRoot no httpd.conf ou criar um alias.
