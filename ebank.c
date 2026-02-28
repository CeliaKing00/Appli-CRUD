#include"headers.h"

DATETIME getCurrentDateTime()
{
    DATETIME dt;

    time_t t = time(NULL);
    struct tm tm = *localtime(&t);

    dt.jour    = tm.tm_mday;
    dt.mois    = tm.tm_mon + 1;
    dt.annee   = tm.tm_year + 1900;
    dt.heure   = tm.tm_hour;
    dt.minute  = tm.tm_min;
    dt.seconde = tm.tm_sec;

    return dt;
}

void afficherDateTime(DATETIME dt)
{
    printf("%d/%d/%d %c %02d:%02d:%02d\n",
           dt.jour,dt.mois,dt.annee,133,dt.heure,dt.minute,dt.seconde);
}

char *generateNumeroCompte()
{
    FILE* file = fopen(FILE_ACCOUNTS, "rb");
    char* numero = malloc(20);
    long taille = getFileSize(FILE_ACCOUNTS);
    int nb = (int)taille/sizeof(ACCOUNT);
    nb++;
    sprintf(numero, "CPT-%03d", nb);
    return numero;
}

// Vérifie si un numéro de téléphone existe déjà dans les comptes
int telephoneExiste(char tel[]) {
    FILE *f = fopen(FILE_CUSTOMERS, "rb");
    CUSTOMER c;
    if(f == NULL) return 0; // fichier vide → pas de doublon

    while(fread(&c, sizeof(CUSTOMER), 1, f) == 1) {
        if(strcmp(c.numero, tel) == 0) { // ici on suppose owner contient le tel
            fclose(f);
            return 1; // existe déjà
        }
    } fclose(f);
    return 0; // unique
}

char *generateNumeroOperation()
{
    FILE* file = fopen(FILE_OPERATIONS, "rb");
    char* numero = malloc(20);
    long taille = getFileSize(FILE_OPERATIONS);
    int nb = (int)taille/sizeof(OPERATION);
    nb++;
    sprintf(numero, "OP-%03d", nb);
    return numero;
}

// Créer un compte pour un nouveau client
void creerNouveauClient() {
    CUSTOMER cust;
    ACCOUNT acc;

    printf("Nom : ");
    fgets(cust.nom, sizeof(cust.nom), stdin);
    cust.nom[strcspn(cust.nom, "\n")] = 0;

    printf("Prenom : ");
    fgets(cust.prenom, sizeof(cust.prenom), stdin);
    cust.prenom[strcspn(cust.prenom, "\n")] = 0;

    do {
        printf("Telephone : ");
        fgets(cust.numero, sizeof(cust.numero), stdin);
        cust.numero[strcspn(cust.numero, "\n")] = 0;

        if(telephoneExiste(cust.numero)) {
            printf("Ce numero de telephone existe deja !\n");
        }
        } while(telephoneExiste(cust.numero));
            saveCustomer(FILE_CUSTOMERS, cust);

            strcpy(acc.numero, generateNumeroCompte());
            strcpy(acc.customerNumero, cust.numero);
            acc.balance = 00;
            acc.createdAt = getCurrentDateTime();
            saveAccountInFile(FILE_ACCOUNTS, acc);
            printf("Compte %s cree avec succes pour %s %s.\n", acc.numero, cust.nom, cust.prenom);
    }

// verifier un compte pour un client existant
void CompteClientExistant() {
    CUSTOMER cust;
    ACCOUNT acc;
    int trouve = 0;

    puts("Nom : ");
    fgets(cust.nom, sizeof(cust.nom), stdin);
    cust.nom[strcspn(cust.nom, "\n")] = 0;

    puts("Prenom : ");
    fgets(cust.prenom, sizeof(cust.prenom), stdin);
    cust.prenom[strcspn(cust.prenom, "\n")] = 0;

    FILE *f = fopen(FILE_ACCOUNTS, "rb");
    if(f != NULL) {
        ACCOUNT temp;

        while(fread(&temp, sizeof(ACCOUNT), 1, f) == 1) {
           if(strcmp(cust.nom, cust.nom) == 0 && strcmp(cust.prenom, cust.prenom) == 0) {
               trouve = 1;
                break;
            }
        } fclose(f);
    }
    if(!trouve) {
        printf("Client non trouve ! Création de Nouveau client.\n");
        return;
    }
    // Création du compte lié au client trouvé
    strcpy(acc.numero, generateNumeroCompte());
    strcpy(acc.customerNumero, cust.numero);         // lien avec le client
    acc.balance = 00;
    acc.createdAt = getCurrentDateTime();

    saveAccountInFile(FILE_ACCOUNTS, acc);

    printf("Compte %s cree avec succès pour %s %s\n", acc.numero, cust.nom, cust.prenom);
}

// Fonction principale modifiée du menu
void creerCompte() {
    int choix;
    printf("1. Nouveau client\n 2. Client existant\n");
    do {
        printf("Faites un choix : ");
        scanf("%d", &choix);
        getchar(); // consommer le '\n' restant
    } while(choix != 1 && choix != 2);

    if(choix == 1) {
            creerNouveauClient();
    } else {
        CompteClientExistant();
    }
}

void listerComptes() {
    ACCOUNT acc;
    FILE *f = fopen(FILE_ACCOUNTS, "rb");
    if(f == NULL) return;

    char line[512];
    printf("\n===================================================================================\n");
    printf("| %-10s | %-19s | %-12s | %-29s |\n", "N. COMPTE", "DATE CREATION", "SOLDE", "TELEPHONE");
    printf("===================================================================================\n");

    while(fgets(line, sizeof(line), f)) {
        if(sscanf(line, "%[^|]|%[^|]|%f|%d-%d-%d|%d:%d:%d",
           acc.numero, acc.customerNumero, &acc.balance,
           &acc.createdAt.jour, &acc.createdAt.mois, &acc.createdAt.annee,
           &acc.createdAt.heure, &acc.createdAt.minute, &acc.createdAt.seconde) == 9) {
            afficherCompte(acc);
        }
    }
    printf("===================================================================================\n");
    fclose(f);
}

void listerComptesParClient() {
    CUSTOMER c;
    ACCOUNT acc;
    FILE *fCust = fopen(FILE_CUSTOMERS, "r");
    if(!fCust) return;

    char lineC[512], lineA[512];
    while(fgets(lineC, sizeof(lineC), fCust)) {
        sscanf(lineC, "%[^|]|%[^|]|%s", c.numero, c.nom, c.prenom);
        printf("\nClient : %s %s - %s\n", c.nom, c.prenom, c.numero);
        printf("--------------------------------------------------\n");

        FILE *fAcc = fopen(FILE_ACCOUNTS, "r");
        int trouve = 0;
        if(fAcc) {
            while(fgets(lineA, sizeof(lineA), fAcc)) {
                sscanf(lineA, "%[^|]|%[^|]|%f|%d-%d-%d|%d:%d:%d",
                       acc.numero, acc.customerNumero, &acc.balance,
                       &acc.createdAt.jour, &acc.createdAt.mois, &acc.createdAt.annee,
                       &acc.createdAt.heure, &acc.createdAt.minute, &acc.createdAt.seconde);
                if(strcmp(acc.customerNumero, c.numero) == 0) {
                    printf("Compte : %s | Solde : %.2f | Date : %02d/%02d/%04d\n",
                           acc.numero, acc.balance, acc.createdAt.jour, acc.createdAt.mois, acc.createdAt.annee);
                    trouve = 1;
                }
            }
            fclose(fAcc);
        }
        if(!trouve) printf("Aucun compte pour ce client.\n");
    }
    fclose(fCust);
}

ACCOUNT *rechercherCompteParNumero(char numeroCompte[])
{
    FILE *f = fopen(FILE_ACCOUNTS, "rb");
    ACCOUNT *acc = malloc(sizeof(ACCOUNT));
    if (f == NULL)
    {
        return NULL;
    }
    while (fread(acc, sizeof(ACCOUNT), 1, f) == 1)
    {
        if (strcasecmp(numeroCompte, acc->numero) == 0)
        {
            fclose(f);
            return acc;
        }
    }
    fclose(f);
    free(acc);
    return NULL;
}


void depot(char numeroCompte[], float amount) {
    ACCOUNT *target = rechercherCompteParNumero(numeroCompte);
    if(target == NULL) {
        printf("Compte %s introuvable.\n", numeroCompte);
        return;
    }

    FILE *f = fopen(FILE_ACCOUNTS, "r");
    FILE *temp = fopen("temp.txt", "w");
    char line[512];
    ACCOUNT acc;

    while (fgets(line, sizeof(line), f)) {
        sscanf(line, "%[^|]|%[^|]|%f|%d-%d-%d|%d:%d:%d",
               acc.numero, acc.customerNumero, &acc.balance,
               &acc.createdAt.jour, &acc.createdAt.mois, &acc.createdAt.annee,
               &acc.createdAt.heure, &acc.createdAt.minute, &acc.createdAt.seconde);

        if (strcmp(acc.numero, numeroCompte) == 0) {
            acc.balance += amount;
        }
        fprintf(temp, "%s|%s|%.2f|%d-%d-%d|%d:%d:%d\n",
                acc.numero, acc.customerNumero, acc.balance,
                acc.createdAt.jour, acc.createdAt.mois, acc.createdAt.annee,
                acc.createdAt.heure, acc.createdAt.minute, acc.createdAt.seconde);
    }
    fclose(f); fclose(temp);
    remove(FILE_ACCOUNTS);
    rename("temp.txt", FILE_ACCOUNTS);

    // Enregistrement de l'opération
    OPERATION op;
    op.amount = amount;
    strcpy(op.numero, generateNumeroOperation());
    strcpy(op.numeroCompte, numeroCompte);
    op.operationDate = getCurrentDateTime();
    strcpy(op.type, "DEPOT");
    saveOperationInFile(FILE_OPERATIONS, op);

    printf("Depot de %.2f effectue sur le compte %s.\n", amount, numeroCompte);
    free(target);
}

void retrait(char numeroCompte[], float montant){
    FILE *f = fopen(FILE_ACCOUNTS, "rb+");
    if(f == NULL) {
        printf("Erreur ouverture fichier.\n");
        return;
    }
    ACCOUNT *acc = rechercherCompteParNumero(numeroCompte);
    if(acc != NULL) {
        if(acc->balance >= montant) {
            acc->balance -= montant;
            fseek(f, -sizeof(ACCOUNT), SEEK_CUR);
            fwrite(acc, sizeof(ACCOUNT), 1, f);
            printf("Retrait de %.2f effectue sur le compte %s.\n", montant, numeroCompte);
            OPERATION op;

            op.amount = montant;
            strcpy(op.numero, generateNumeroOperation());
            strcpy(op.numeroCompte, numeroCompte);
            op.operationDate = getCurrentDateTime();
            strcpy(op.type, "RETRAIT");
            saveOperationInFile(FILE_OPERATIONS, op);
        } else {
            puts("Solde insuffisant.");
        }
    } else {
        printf("Compte %s introuvable.\n", numeroCompte);
    }
    fclose(f);
    free(acc);
}

void listerOperations()
{
    OPERATION op;
    FILE *f = fopen(FILE_OPERATIONS, "rb");
    rewind(f);
    printf("\n========================================================================================================\n");
    printf("| %-10s | %-19s | %-12s | %-30s | %-17s |\n",
           "NUMERO",
           "DATE OPERATION",
           "MONTANT",
           "NUMERO COMPTE",
           "TYPE OPERATION");
    printf("========================================================================================================\n");
    while(fread(&op, sizeof(OPERATION), 1, f) == 1)
    {
        afficherOperation(op);
    }
    printf("========================================================================================================\n");
    fclose(f);
}

void listerOperationsParCompte() {
    ACCOUNT acc;
    OPERATION op;

    FILE *fAcc = fopen(FILE_ACCOUNTS, "rb");
    if(fAcc == NULL) {
        printf("Aucun compte.\n");
        return;
    }

    FILE *fOp = fopen(FILE_OPERATIONS, "rb");
    if(fOp == NULL) {
        printf("Aucune operation.\n");
        fclose(fAcc);
        return;
    }

    while(fread(&acc, sizeof(ACCOUNT), 1, fAcc) == 1) {
        printf("\nCompte : %s | Propriétaire : %s | Solde : %.2f\n",
               acc.numero, acc.customerNumero, acc.balance);
        printf("--------------------------------------------------------------\n");

        rewind(fOp); // parcourir toutes les opérations pour ce compte
        int trouve = 0;
        while(fread(&op, sizeof(OPERATION), 1, fOp) == 1) {
            if(strcmp(op.numeroCompte, acc.numero) == 0) {
                printf("Operation : %s | Type : %s | Montant : %.2f | Date : %02d/%02d/%04d %02d:%02d:%02d\n",
                       op.numero, op.type, op.amount,
                       op.operationDate.jour, op.operationDate.mois, op.operationDate.annee,
                       op.operationDate.heure, op.operationDate.minute, op.operationDate.seconde);
                trouve = 1;
            }
        } if(!trouve) printf("Aucune operation pour ce compte.\n");
    }
    fclose(fOp);
    fclose(fAcc);
}

int nombreComptes()
{
    long taille = getFileSize(FILE_ACCOUNTS);
    return (int)taille/sizeof(ACCOUNT);
}

void nombreOperationParType(char numeroCompte[]) {

int nombreOperationsParCompte(char numeroCompte[]) {
    OPERATION op;
    int total = 0;

    FILE *f = fopen(FILE_OPERATIONS, "rb");
    if (f == NULL) {
        printf("Aucune opération enregistrée.\n");
        return 0;
    }

    while (fread(&op, sizeof(OPERATION), 1, f) == 1) {
        if (strcmp(op.numeroCompte, numeroCompte) == 0) {
            total++;
        }
    }

    fclose(f);
    return total;
}

int quitterApplication()
{
    puts("Bye Bye !");
    return 0;
}

long getFileSize(char filename[])
{
    FILE *f = fopen(filename, "rb");
    long taille = 0;
    if (f == NULL)
    {
        printf("Erreur ouverture fichier.\n");
        return -1;
    }
    fseek(f, 0, SEEK_END);
    taille = ftell(f);
    fclose(f);
    return taille;
}

void saveAccountInFile(char filename[], ACCOUNT acc)
{
    FILE *f = fopen(filename, "ab");
    fwrite(&acc, sizeof(ACCOUNT), 1, f);
    fclose(f);
}

int getAccounts(ACCOUNT accounts[], int max) {
    FILE *f = fopen("accounts.txt", "r");
    if (!f) { perror("Error opening file"); return 0; }

    int count = 0;
    while (count < max &&
           fscanf(f, "%44[^|]|%44[^|]|%f|%d-%d-%d|%d:%d:%d",
                  accounts[count].numero,
                  accounts[count].customerNumero,
                  &accounts[count].balance,
                  &accounts[count].createdAt.jour,
                  &accounts[count].createdAt.mois,
                  &accounts[count].createdAt.annee,
                  &accounts[count].createdAt.heure,
                  &accounts[count].createdAt.minute,
                  &accounts[count].createdAt.seconde) == 9) {
        count++;
    }

    fclose(f);
    return count;
}

void saveOperationInFile(char filename[], OPERATION op)
{
    FILE *f = fopen(filename, "ab");
    fwrite(&op, sizeof(OPERATION), 1, f);
    fclose(f);
}

int getOperations(OPERATION operations[], int max) {
    FILE *f = fopen("operations.txt", "r");
    if (!f) { perror("Error opening file"); return 0; }

    int count = 0;
    while (count < max &&
           fscanf(f, "%44[^|]|%49[^|]|%f|%44[^|]|%d-%d-%d-%d-%d-%d",
                  operations[count].numero,
                  operations[count].type,
                  &operations[count].amount,
                  operations[count].numeroCompte,
                  &operations[count].operationDate.jour,
                  &operations[count].operationDate.mois,
                  &operations[count].operationDate.annee,
                  &operations[count].operationDate.heure,
                  &operations[count].operationDate.minute,
                  &operations[count].operationDate.seconde) == 10) {
        count++;
    }

    fclose(f);
    return count;
}

void saveCustomer(char *filename, CUSTOMER c) {
    FILE *f = fopen(filename, "ab");
    if (!f) { perror("Error opening file"); return; }

    fprintf(f, "%s|%s|%s\n", c.numero, c.nom, c.prenom);

    fclose(f);
}

int getCustomers(CUSTOMER customers[], int max) {
    FILE *f = fopen("customers.txt", "r");
    if (!f) { perror("Error opening file"); return 0; }

    int count = 0;
    while (count < max &&
           fscanf(f, "%44[^|]|%49[^|]|%49[^\n]",
                  customers[count].numero,
                  customers[count].nom,
                  customers[count].prenom) == 3) {
        count++;
    }

    fclose(f);
    return count;
}

void afficherOperation(OPERATION op) {
    printf("| %-10.10s | %02d/%02d/%04d %02d:%02d:%02d | %-12.2f | %-30s | %-17s |\n",
           op.numero,
           op.operationDate.jour,
           op.operationDate.mois,
           op.operationDate.annee,
           op.operationDate.heure,
           op.operationDate.minute,
           op.operationDate.seconde,
           op.amount,
           op.numeroCompte,
           op.type);
}

void afficherCompte(ACCOUNT acc)
{
    printf("| %-10s | %02d/%02d/%04d %02d:%02d:%02d | %-12.2f | %-29s |\n",
           acc.numero,
           acc.createdAt.jour,
           acc.createdAt.mois,
           acc.createdAt.annee,
           acc.createdAt.heure,
           acc.createdAt.minute,
           acc.createdAt.seconde,
           acc.balance,
           acc.customerNumero);
           }







