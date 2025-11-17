  function printReleve() {
            // Créer une fenêtre d'impression avec le contenu du relevé
            const printWindow = window.open('', '', 'width=800,height=600');
            const releveContent = document.getElementById('releve-modal').querySelector('.modal-content').innerHTML;

            printWindow.document.open();
            printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Relevé de Notes</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; margin-bottom: 20px; }
                .title { font-size: 20px; font-weight: bold; }
                .subtitle { font-size: 16px; color: #555; }
                .student-info { margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .summary { margin-top: 20px; padding: 10px; background-color: #f9f9f9; }
                .summary-item { display: flex; justify-content: space-between; margin-bottom: 5px; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #777; }
                .signature { margin-top: 50px; border-top: 1px solid #000; width: 200px; padding-top: 5px; }
                .note-excellent { color: #28a745; font-weight: bold; }
                .note-good { color: #17a2b8; }
                .note-average { color: #ffc107; }
                .note-poor { color: #dc3545; }
            </style>
        </head>
        <body>
            ${releveContent}
            <script>
                window.onload = function() {
                    window.print();
                    window.close();
                };
    </script>
</body>

</html>
`);
printWindow.document.close();
}