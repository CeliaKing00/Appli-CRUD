typedef struct{
    int jour;
    int mois;
    int annee;
    int heure;
    int minute;
    int seconde;
} DATETIME;

typedef struct {
    char nom[50];
    char prenom[50];
    char numero[45]; // unique
} CUSTOMER;

typedef struct
{
    char numero[45];
    char customerNumero[45];//relie le compte � un customer
    float balance;
    DATETIME createdAt;
} ACCOUNT;

typedef struct {
    char numero[45];
    char type[50]
    ;
    float amount;
    char numeroCompte[45];
    DATETIME operationDate;
} OPERATION;

DATETIME getCurrentDateTime();
void afficherDateTime(DATETIME dt);

char *generateNumeroCompte();
char *generateNumeroOperation();
int telephoneExiste(char tel[]);

void creerCompte();
void creerNouveauClient();
void CompteClientExistant();

void listerComptes();
void listerComptesParClient();
ACCOUNT *rechercherCompteParNumero(char[]);
void afficherCompte(ACCOUNT);

void depot(char[], float);
void retrait(char numeroCompte[], float montant);

void listerOperations();
void listerOperationsParCompte();
int nombreComptes();
void afficherOperation(OPERATION);
void nombreOperationParType(char numeroCompte[]);
int nombreOperationsParCompte(char numeroCompte[]);

long getFileSize(char[]);
void saveAccountInFile(char[], ACCOUNT);
void saveOperationInFile(char[], OPERATION);
void saveCustomer(char[], CUSTOMER c);
int quitterApplication();

