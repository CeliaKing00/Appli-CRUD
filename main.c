#include"headers.h"

int main() {
    int choice, nb;
    char numero[45];
    float montant;

    do{
        puts("===============MENU=================");
        puts("1. Creation compte");
        puts("2. Liste comptes ");
        puts("3. Liste comptes par clients");
        puts("4. Recherche compte");
        puts("5. Depot");
        puts("6. Retrait");
        puts("7. Liste operations");
        puts("8. Liste operations par compte");
        puts("9. Nombre de comptes");
        puts("10. Nombre d'operation par compte");
        puts("11. Nombre d'operations par type d'un compte");
        puts("13. Quitter");
        puts("====================================");


        do{
            puts("Faites un choix !");
            scanf("%d",&choice);
            getchar();

        } while(choice<1 || choice>13);
        getchar();

        switch(choice) {

        case 1: //creerCompte();
                puts("  1. Nouveau Client");
                puts("  2. Client existant");
                do {
                    puts("Faites un choix !");
                    scanf("%d",&choice);
                } while(choice<1 || choice>2);
                    getchar();
                switch(choice) {
                    case 1:
                        creerNouveauClient();
                        PAUSE
                        CLEAR
                        break;
                    case 2:
                        CompteClientExistant();
                        PAUSE
                        CLEAR
                        break;
                }
            break;

        case 2:
            puts("Liste des comptes");
            listerComptes();
            PAUSE
            CLEAR
            break;

        case 3:
            puts("Liste des comptes par client");
            listerComptesParClient();
            PAUSE
            CLEAR
            break;

        case 4:
            puts("Donner le numero de compte a rechercher ");
            fgets(numero, sizeof(numero), stdin);
            numero[strcspn(numero, "\n")] = 0;

            ACCOUNT *account = rechercherCompteParNumero(numero);
            printf("Numero saisi: %s\n", numero);
            if(account != NULL) {
                puts("Compte Trouve");
                afficherCompte(*account);
                free(account);
            } else {
                puts("Compte introuvable");
            }
            PAUSE
            CLEAR
            break;

        case 5:
            puts("Donner le numero de compte a deposer");
            fgets(numero, sizeof(numero), stdin);
            numero[strcspn(numero, "\n")] = 0;

            do {
                puts("Donner le montant a deposer");
                scanf("%f",&montant);
            } while(montant<=0);
            depot(numero, montant);
            PAUSE
            CLEAR
            break;

        case 6:
            puts("Donner le numero de compte a retirer");
            fgets(numero, sizeof(numero), stdin);
            numero[strcspn(numero, "\n")] = 0;

            do {
                puts("Donner le montant a retirer");
                scanf("%f",&montant);
            } while(montant<=0);
            retrait(numero, montant);
            PAUSE
            CLEAR
            break;

        case 7:
            puts("Liste des operations");
            listerOperations();
            PAUSE
            CLEAR
            break;

        case 8:


        case 9:
            nb = nombreComptes();
            if(nb != 0) {
                printf("Nombre de comptes : %d\n", nb);
            } else {
                puts("Aucun compte");
            } PAUSE
              CLEAR
            break;

        case 10:
            int nombreOperationsParType(char type[]) {
            OPERATION op;
            int total = 0;

            FILE *f = fopen(FILE_OPERATIONS, "rb");
            if (f == NULL) {
                printf("Aucune operation enregistree.\n");
                return 0;
            }

            while (fread(&op, sizeof(OPERATION), 1, f) == 1) {
                if (strcmp(op.type, type) == 0) {
                    total++;
                }
            }

            fclose(f);
            return total;
        }

        case 11:
            char type[20];
            puts("Nombre d'operations par type");
            printf("Donner le type(DEPOT ou RETRAIT)");
            fgets(type, sizeof(type), stdin);
            type[strcspn(type, "\n")] = 0;

            int total = nombreOperationsParType(type);

            printf("Nombre total d'operations de type %s : %d\n", type, total);

            PAUSE;
            CLEAR;
            break;

        case 13:
            quitterApplication();
            exit(0);
        }
    } while(1);
return 1;
}
