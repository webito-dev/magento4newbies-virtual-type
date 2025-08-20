# Magento 4 newbies - Virtual Type

Magento 4 newbies è una raccolta di video in lingua italiana dove Webito spiega come sviluppare in Magento2.
Questa repo in particolare è stata utilizzata durante la registrazione del video esplicativo dell'utilizzo del virtual type in Magento.

---


## Argomenti trattati nel video

Nel video viene spiegato il meccanismo del virtual type creando dei nuovi carrier con relativi tracking (SDA, GLS) partendo da BRT come carrier di partenza.
Non essendo necessario modificare in alcun modo il comportamento di tale classe l'utilizzo del virtual type permette di riutilizzarne il codice cambiando gli argomenti e creando degli alias per i due nuovi carrier.
Nel video viene anche spiegato il funzionamento dei log di magento, in particolare come utilizzando virtual type ed argument preference si può generare dei file di log specifici senza duplicare nemmeno una linea di codice PHP.



## Installazione

1. Puoi installare il modulo in un progetto Magento 2/Mage-OS tramite composer:
    ```
    composer config repositories.webito-dev vcs https://github.com/webito-dev/magento4newbies-virtual-type
    composer require webito-dev/magento4newbies-virtual-type
    ```
   Oppure copiando direttamente il contenuto di questa repository nella cartella app/code/Webito/VirtualTypeTest del tuo progetto.


2. Abilita il modulo
    ```
    bin/magento module:enable Webito_VirtualTypeTest
    bin/magento setup:upgrade
    ```


3. Compila la dependency injection di Magento
    ```
    bin/magento setup:di:compile
    ```

## A proposito di Webito e degli autori di Magento 4 newbies 

Davide Lunardon e Samuele Martini sono due sviluppatori fullstack web specializzati nella consulenza e-commerce con particolare verticalità nello sviluppo con Magento.
Con più di 20 anni di esperienza nel settore web e-commerce, dati dalla somma delle carriere dei due, Webito cerca di ridurre la curva di apprendimento legata allo sviluppo su Magento tramite la creazione di video youtube nella rubrica "Magento 4 newbies".
I due autori sono anche contributori per la piattaforma Mage-OS, mirror di Magento Opensource supportato da una vasta community che si prefigge come obiettivo l'evoluzione e la manutenzione dell'applicativo Magento.
