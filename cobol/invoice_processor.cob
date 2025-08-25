       IDENTIFICATION DIVISION.
       PROGRAM-ID. INVOICEPROC.

       ENVIRONMENT DIVISION.
       INPUT-OUTPUT SECTION.
       FILE-CONTROL.
           SELECT INFILE ASSIGN TO "../storage/app/input.txt"
               ORGANIZATION IS LINE SEQUENTIAL.
           SELECT OUTFILE ASSIGN TO "../storage/app/output.txt"
               ORGANIZATION IS LINE SEQUENTIAL.

       DATA DIVISION.
       FILE SECTION.
       FD INFILE.
       01 IN-RECORD.
           05 PRODUCT-NAME     PIC X(15).
           05 QUANTITY         PIC 9(3).
           05 UNIT-PRICE       PIC S9(5).

       FD OUTFILE.
       01 OUT-RECORD          PIC X(100).

       WORKING-STORAGE SECTION.
       01 TOTAL-AMOUNT        PIC 9(7)V99.
       01 TOTAL-AMOUNT-DISP   PIC $$$,$$$,$$9.99.
       01 TVA-AMOUNT-DISP     PIC $$$,$$$,$$9.99.
       01 OUT-LINE            PIC X(100).

       01 SECUND-LINE         PIC X(100).
          

       01 VARIABLES.
           05 TVA PIC 9(2) VALUE 20.
           05 TVA-AMOUNT PIC 9(7)V99.

       PROCEDURE DIVISION.
       MAIN-SECTION.
           OPEN INPUT INFILE
           OPEN OUTPUT OUTFILE

           READ INFILE
               AT END
                   MOVE "NO INPUT FOUND" TO OUT-LINE
                   WRITE OUT-RECORD FROM OUT-LINE
                   GO TO END-PROG
           END-READ

           COMPUTE TOTAL-AMOUNT = QUANTITY * UNIT-PRICE
           MOVE TOTAL-AMOUNT TO TOTAL-AMOUNT-DISP

           COMPUTE TVA-AMOUNT = TOTAL-AMOUNT * TVA / 100
           MOVE TVA-AMOUNT TO TVA-AMOUNT-DISP

           STRING "Product: " PRODUCT-NAME
                  " | Total: " TOTAL-AMOUNT-DISP
                  " | TVA (20%): " TVA-AMOUNT-DISP
                  DELIMITED BY SIZE
                  INTO OUT-LINE
           WRITE OUT-RECORD FROM OUT-LINE
               
           .

       END-PROG.
           CLOSE INFILE
           CLOSE OUTFILE
           STOP RUN.
