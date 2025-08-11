<?php
        require_once '../fpdf/fpdf.php';
      
        class myPDF extends FPDF {
            
            function header(){
                $this->SetFont('Arial', 'B', 14);
                $this->Cell(276,5,'Hours worked',0,0, 'C');
                $this->Ln();
                $this->SetFont('Times', '', 12);
                $this->Cell(276,10, 'Header title',0,0, 'C');
                 $this->Ln();
            }
            
            function footer(){
                $this->SetY(-15);
                $this->SetFont('Arial', '',8);
                $this->Cell(0,10,'Page',$this->PageNo(), '/{nb]',0,0,'C');
            }
            
            function details($details){
                $this->SetFont('Arial', 'B', 14);
                $this->Cell(276,5,'Company:'. $details[0] . ' ' . 'Employee:'. ' '. $details[1]   ,0,0, 'C');
                $this->Ln(); 
            }
            
            function headerTable(){
                
               $this->SetFont('Times', 'B',12);
               $this->Cell(40,10, 'Date',1,0, 'C');
               $this->Cell(40,10, 'Duration',1,0, 'C');
                $this->SetFont('Arial', '',8);
                 $this->Ln();
            }
            
            
             function viewTable($hours){
               $this->SetFont('Times', '',12);
               foreach($hours as $hour){
               $this->Cell(40,10,$hour[1],1,0, 'C');
               $this->Cell(40,10,$hour[2] . "Hrs" . $hour[3] . "Min",1,0, 'C');
                 $this->Ln();
               }
            }
            
            
        }
        $pdf = new myPDF();
        $pdf->AliasNbPages();
        $pdf->AddPage('L','A4',0);
        $pdf->details($details);
        $pdf->headerTable();
         $pdf->viewTable($hours);
        $pdf->Output();
        ?>

