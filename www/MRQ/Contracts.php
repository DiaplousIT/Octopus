<?php

//---------------------------------------------------------------------------
//- Name    :   Contracts.php                                               -
//- Descript:   Contract Datenerfassung                                     -
//- created :   30.11.2012 - B. Fischer                                     -
//- change  :   11.12.2012 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             12.12.2012 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetTermsByCompanyId()             zugefuegt           -
//-             13.12.2012 - B. Fischer                                     -
//-                 - GetContractData()                 geaendert           -
//-                 - GetViaPorts()                     zugefuegt           -
//-             14.12.2012 - B. Fischer                                     -
//-                 - GetGmtTimeDiff()                  zugefuegt           -
//-             19.12.2012 - B. Fischer                                     -
//-                 - GetTermsById()                    zugefuegt           -
//-                 - ContractsSave()                   geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             20.12.2012 - B. Fischer                                     -
//-                 - CalculateTimeDiff()               zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - ConvertStr()                      zugefuegt           -
//-             21.12.2012 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - CheckContractData()               zugefuegt           -
//-             27.12.2012 - B. Fischer                                     -
//-                 - ListContracts()                   zugefuegt           -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - $bBack (Close)                    zugefuegt           -
//-                 - GetLastSCNoFromContracts()        zugefuegt           -
//-                 - ContractsSave()                   geaendert           -
//-                 - GetLfdContractNoByCompanyId()     zugefuegt           -
//-                 - CreateContractID()                zugefuegt           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             11.01.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             14.01.2013 - B. Fischer                                     -
//-                 - ContractsSave()                   geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetContractData()                 geaendert           -
//-                 - CheckContractData()               geaendert           -
//-             15.01.2013 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-             16.01.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             17.01.2013 - B. Fischer                                     -
//-                 - WithdrawnContract()               zugefuegt           -
//-                 - DeclineContract()                 zugefuegt           -
//-                 - ConcludeContract()                zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-                 - ReopenContract()                  zugefuegt           -
//-             18.01.2013 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - GetContractData()                 geaendert           -
//-                 - $bPricing  zugefuegt                                  -
//-              7.03.2013 - B. Fischer                                     -
//-                 - Erstansicht auf Listenmodus umgestellt                -
//-                 - Concluded Contracts aktiviert                         -
//-                 - ContractsOut()                    geaendert           -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - $nReederID    zugefuegt                               -
//-                 - SelectReeder()                    zugefuegt           -
//-              8.03.2013 - B. Fischer                                     -
//-                 - $sBodyJSFileName zugefuegt                            -
//-                 - ContractsOut()                    geaendert           -
//-             10.04.2013 - B. Fischer                                     -
//-                 - GetCompanyIdByUserId()    in LIB verschoben           -
//-             19.04.2013 - B. Fischer                                     -
//-                 - GetStatements()                   zugefuegt           -
//-                 - ContractsSave()                   geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             22.04.2013 - B. Fischer                                     -
//-                 - SelectReeder() nur auf der Listenseite                -
//-             29.04.2013 - B. Fischer                                     -
//-                 - SetzeContractsMitSameContrIdWithdrawn() zugefuegt     -
//-                 - ConcludeContract()                geaendert           -
//-                 - ListContracts()                   geaendert           -
//-                 - GetContractStatus()               zugefuegt           -
//-              7.05.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-              8.05.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetContractData()                 geaendert           -
//-                 - SendContractInfoMail()            zugefuegt           -
//-             22.05.2013 - B. Fischer                                     -
//-                 - SendContractInfoMail()            geaendert           -
//-                 - ListContracts()                   geaendert           -
//-                 - $nCancelFilter                    zugefuegt           -
//-                 - CancelFilter()                    zugefuegt           -
//-             31.05.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-              3.06.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-              4.06.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetStatements()                   geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-              1.07.2013 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-              5.07.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ConcludeContract()                geaendert           -
//-              8.07.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-              9.07.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - CancelFilter()                    geaendert           -
//-             10.07.2013 - B. Fischer                                     -
//-                 - GetContractStatus()               geaendert           -
//-                 - GetListContracts()                zugefuegt           -
//-                 - ListContracts()                   geaendert           -
//-                 - SendContractInfoMail()            geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - CheckContractData()               geaendert           -
//-             11.07.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             12.07.2013 - B. Fischer                                     -
//-                 - ContractsSave()                   geaendert           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             15.07.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - GetContractData()                 geaendert           -
//-                 - GetViaPorts()                     geaendert           -
//-                 - CheckContractData()               geaendert           -
//-             16.07.2013 - B. Fischer                                     -
//-                 - ReopenContract()                  geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-                 - SendContractInfoMail()            geaendert           -
//-             18.07.2013 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - Temp Session fuer EIN Contract eingebunden            -
//-                 - ContractsOut()                    geaendert           -
//-             19.07.2013 - B. Fischer                                     -
//-                 - GetNotExpiredAccessByContractId() zugefuegt           -
//-                 - ListContracts()                   geaendert           -
//-             22.07.2013 - B. Fischer                                     -
//-                 - GetCompanyNameById() in LIB verschoben                -
//-             24.07.2013 - B. Fischer                                     -
//-                 - GetContractData()                 geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             25.07.2013 - B. Fischer                                     -
//-                 - ContractsSave()                   geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             26.07.2013 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-              1.08.2013 - B. Fischer                                     -
//-                 - ContractsSave()                   geaendert           -
//-                 - $bLock  zugefuegt                                     -
//-                 - IsLockedBy()                      zugefuegt           -
//-                 - LockContract()                    zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-              8.08.2013 - B. Fischer                                     -
//-                 - UnLockStatement()                 zugefuegt           -
//-             13.08.2013 - B. Fischer                                     -
//-                 - LockContract()                    geaendert           -
//-                 - ConcludeContract()                geaendert           -
//-             15.08.2013 - B. Fischer                                     -
//-                 - GetContractStatus() in LIB verschoben                 -
//-                 - LockContract()                    geaendert           -
//-             24.09.2013 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-              2.10.2013 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             10.10.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             11.10.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - CheckContractData()               geaendert           -
//-             18.10.2013 - B. Fischer                                     -
//-                 - SendContractInfoMail()            geaendert           -
//-                 - ConcludeContract()                geaendert           -
//-             21.10.2013 - B. Fischer                                     -
//-                 - GetSameContractIDs()              zugefuegt           -
//-                 - ReopenContract()                  geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             25.10.2013 - B. Fischer                                     -
//-                 - CreateSortOptions()               zugefuegt           -
//-                 - SendContractInfoMail()            geaendert           -
//-                 - LockContract()                    geaendert           -
//-             28.10.2013 - B. Fischer                                     -
//-                 - Mit $bUseStatements  Statement Erfassung/Verarbeitung -
//-                     deaktiviert (in jeder betreffenden Funktion)        -
//-             29.10.2013 - B. Fischer                                     -
//-                 - ListContracts()                   geaendert           -
//-                 - ContractCancelation()             zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-              4.11.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetContractData()                 geaendert           -
//-             12.11.2013 - B. Fischer                                     -
//-                 - LockContract()                    geaendert           -
//-                 - Nach Save eines New Contracts wechselt die Ansicht    -
//-                     in Listenmodus Proposed Contracts                   -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - GetListContracts()                geaendert           -
//-                 - ListContracts()                   geaendert           -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             13.11.2013 - B. Fischer                                     -
//-                 - GetTermsByCompanyId()             geaendert           -
//-                 - GetTermsById()                    geaendert           -
//-                 - GetContractData()                 geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             14.11.2013 - B. Fischer                                     -
//-                 - GetContractData()                 geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             26.11.2013 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - GetContractData()                 geaendert           -
//-                 - SelectUseCondition()              zugefuegt           -
//-                 - GetTermCompany()                  zugefuegt           -
//-                 - GetTermsByCompanyId() in LIB ausgelagert              -
//-             27.11.2013 - B. Fischer                                     -
//-                 - SelectUseCondition()              geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-              6.12.2013 - B. Fischer                                     -
//-                 - SendContractInfoMail() -> LIB verschoben              -
//-              9.12.2013 - B. Fischer                                     -
//-                 - ConcludeContract()                geaendert           -
//-             15.01.2014 - B. Fischer                                     -
//-                 - ListContracts()                   geaendert           -
//-             16.01.2014 - B. Fischer                                     -
//-                 - SetApprovedDeclinedByPmsc()       zugefuegt           -
//-                 - $nApproveDeclineByPmsc zugefuegt                      -
//-                 - GetListContracts()                geaendert           -
//-                 - ListContracts()                   geaendert           -
//-                 - DeclineContract()                 geaendert           -
//-             21.01.2014 - B. Fischer                                     -
//-                 - $bLockFix zugefuegt                                   -
//-                 - LockFixContract()                 zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-             27.01.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             28.01.2014 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             17.02.2014 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             20.02.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             12.03.2014 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             14.03.2014 - B. Fischer                                     -
//-                 - GetTermsById() -> LIB                                 -
//-             17.03.2014 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetContractData()                 geaendert           -
//-             24.03.2014 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             25.03.2014 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             31.03.2014 - B. Fischer                                     -
//-                 - GetContractData()                 geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - CheckContractData()               geaendert           -
//-              4.04.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             11.04.2014 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             10.06.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetContractData()                 geaendert           -
//-             16.06.2014 - B. Fischer                                     -
//-                 - CancelFilter()                    geaendert           -
//-                 - GetListContracts()                geaendert           -
//-             19.06.2014 - B. Fischer                                     -
//-                 - ListContracts()                   geaendert           -
//-                 - GetListContracts()                geaendert           -
//-                 - DateFilter()                      zugefuegt           -
//-             24.06.2014 - B. Fischer                                     -
//-                 - ConcludeContract()                geaendert           -
//-                 - GetPricingTerms()                 zugefuegt           -
//-                 - GetUsedContractTerms()            zugefuegt           -
//-             25.07.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             19.08.2014 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             10.09.2014 - B. Fischer                                     -
//-                 - $sDbOrder zugefuegt                                   -
//-                 - OwnHtmlTabHeader()                zugefuegt           -
//-                 - GetListContracts()                geaendert           -
//-                 - ListContracts()                   geaendert           -
//-                 - OwnHtmlBody()                     geaendert           -
//-             12.09.2014 - B. Fischer                                     -
//-                 - GetListContracts()                geaendert           -
//-             19.09.2014 - B. Fischer                                     -
//-                 - LockContract()                    geaendert           -
//-             25.09.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - CheckContractData()               geaendert           -
//                  - ContractsSave()                   geaendert           -
//-                 - GetContractData()                 geaendert           -
//-              6.10.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             14.10.2014 - B. Fischer                                     -
//-                 - ConcludeContract()                geaendert           -
//-             20.10.2014 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-              5.11.2014 - B. Fischer                                     -
//-                 - ConvertStr(); -> LIB              verschoben          -
//-                 - LockContract()                    geaendert           -
//-             10.11.2014 - B. Fischer                                     -
//-                 - LockContract()                    geaendert           -
//-             20.11.2014 - B. Fischer                                     -
//-                 - ConcludeContract()                geaendert           -
//-             17.12.2014 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - GetTextTemplateText()             zugefuegt           -
//-             19.12.2014 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-             12.01.2015 - B. Fischer                                     -
//-                 - OwnHtmlHeader()                   geaendert           -
//-                                                                         -
//-             15.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             23.01.2015 - B. Fischer                                     -
//-                 - GetPmsc()                         zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-             26.01.2015 - B. Fischer                                     -
//-                 - GetPmsc()                         zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-              3.02.2015 - B. Fischer                                     -
//-                 - CheckTermsByCompanyId()           zugefuegt           -
//-                 - ContractsOut()                    geaendert           -
//-             10.02.2015 - B. Fischer                                     -
//-                 - Mode tsv zugefuegt (Temp Save)                        -
//-                 - ContractsTempSave()               zugefuegt           -
//-                 - GetTmpContracts()                 zugefuegt           -
//-                 - GetTmpPmsc()                      zugefuegt           -
//-                 - GetTmpViaPorts()                  zugefuegt           -
//-                 - TmpContracts()                    zugefuegt           -
//-             11.02.2015 - B. Fischer                                     -
//-                 - RemoveTempContract()              zugefuegt           -
//-                 - DateFilter()                      geaendert           -
//-              3.03.2015 - B. Fischer                                     -
//-                 - CheckContractData()               geaendert           -
//-                 - ContractsOut()                    geaendert           -
//-              5.03.2015 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsTempSave()               geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - GetContractData()                 geaendert           -
//-             26.03.2015 - B. Fischer                                     -
//-                 - SelectReeder()                    geaendert           -
//-             27.04.2015 - B. Fischer                                     -
//-                 - GetProvInvoiceAmount()            zugefuegt           -
//-                 - ConcludeContract()                geaendert           -
//-             21.05.2015 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-             10.06.2015 - B. Fischer                                     -
//-                 - OwnHtmlBody()                     geaendert           -
//-             17.06.2015 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - OwnHtmlBody()                     geaendert           -
//-             19.06.2015 - B. Fischer                                     -
//-                 - $nSCNo zugefuegt                                      -
//-                 - $aTmpArg['df'] + $aTmpArg['df'] zugefuegt             -
//-                 - OwnHtmlBody()                     geaendert           -
//-                 - ListContracts()                   geaendert           -
//-                 - ShowListSameContractNoList()      zugefuegt           -
//-                 - GetListSameContractNo()           zugefuegt           -
//-             25.06.2015 - B. Fischer                                     -
//-                 - ListContracts()                   geaendert           -
//-                 - ShowListSameContractNoList()      geaendert           -
//-              7.07.2015 - B. Fischer                                     -
//-                 - ConcludeContract()                geaendert           -
//-                 - DeclineContract()                 geaendert           -
//-              8.07.2015 - B. Fischer                                     -
//-                 - ContractsSave()                   geaendert           -
//-             15.07.2015 - B. Fischer                                     -
//-                 - ContractsOut()                    geaendert           -
//-                 - ContractsSave()                   geaendert           -
//-                 - CheckContractData()               geaendert           -
//-             20.07.2015 - B. Fischer                                     -
//-                 - JS:ContractConcluded()            geaendert           -
//-             28.07.2015 - B. Fischer                                     -
//-                 - ConcludeContract()                geaendert           -
//-                 - GetProvInvoiceAmount()            deaktiviert         -
//-             30.07.2015 - B. Fischer                                     -
//-                 - Alle Statement Aktionen, Funktionen etc rausgenommen  -
//-              7.09.2015 - B. Fischer                                     -
//-                 - SetzeContractsMitSameContrIdWithdrawn()   geaendert   -
//-                 - WithdrawnContract()                       geaendert   -
//-             15.09.2015 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-                 - GetContractData()                         geaendert   -
//-             24.09.2015 - B. Fischer                                     -
//-                 - SetzeContractsMitSameContrIdWithdrawn()   geaendert   -
//-                 - SetzeContractsMitSameContrIdWithdrawn in Mode cwd     -
//-             30.09.2015 - B. Fischer                                     -
//-                 - SetzeContractsMitSameContrIdWithdrawn()   geaendert   -
//-              6.11.2015 - B. Fischer                                     -
//-                 - $sMode == "cwdscno" zugefuegt                         -
//-                 - SetzeContractsMitSameContrIdWithdrawn()   geaendert   -
//-             12.11.2015 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-                 - GetChartererNameById()                    zugefuegt   -
//-                 - CheckContractData()                       geaendert   -
//-                 - ContractsSave()                           geaendert   -
//-                 - ContractsTempSave()                       geaendert   -
//-                 - GetContractData()                         geaendert   -
//-             19.11.2015 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-              8.12.2015 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-                 - ContractsOut()                            geaendert   -
//-                 - GetContractData()                         geaendert   -
//-              9.12.2015 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-             11.12.2015 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-              4.01.2016 - B. Fischer                                     -
//-                 - OwnHtmlBody()                             geaendert   -
//-              3.02.2017 - B. Fischer                                     -
//-                 - GetListContracts()                        geaendert   -
//-             20.03.2017 - B. Fischer                                     -
//-                 - SetzeContractsMitSameContrIdWithdrawn()   geaendert   -
//-             27.04.2017 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-                 - Propose Liste Anzeigen - Tmp Show Access              -
//-                 - OwnHtmlBody()                             geaendert   -
//-             11.05.2017 - B. Fischer                                     -
//-                 - GetListContracts()                        geaendert   -
//-                 - ListContracts()                           geaendert   -
//-             12.07.2017 - B. Fischer                                     -
//-                 - $aAccess4 zugefuegt (Zugang fuer andere Reeder)       -
//-                 - GetAccess4()                              zugefuegt   -
//-                 - GetListContracts()                        geaendert   -
//-                 - GetListSameContractNo()                   geaendert   -
//-                 - ListContracts()                           geaendert   -
//-                 - ShowListSameContractNoList()              geaendert   -
//-                 - ContractsOut()                            geaendert   -
//-                 - GetContractData()                         geaendert   -
//-             26.07.2017 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-              6.10.2017 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-             11.10.2017 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             23.11.2017 - B. Fischer                                     -
//-                 - SelectCharterer()                         geaendert   -
//-                 - ContractsOut()                            geaendert   -
//-                 - GetChartererNameById()                    geaendert   -
//-             27.11.2017 - B. Fischer                                     -
//-                 - ContractsOut()    Button NewGuardconContact von       -
//-                     ContractsOut() nach SelectCharterer() verschoben    -
//-                 - SelectCharterer()                         geaendert   -
//-                 - CheckContractData()                       geaendert   -
//-                 - ContractsTempSave()                       geaendert   -
//-             29.11.2017 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             24 - 29.01.2018 - B. Fischer                                -
//-                 - IsWithoutPmsc()  eingebunden  (ohne PMSC + Abrechnung)-
//-                 - ContractsOut()                            geaendert   -
//-                 - SelectReeder()                            geaendert   -
//-                 - CheckContractData()                       geaendert   -
//-                 - ContractsSave()                           geaendert   -
//-                 - ContractsTempSave()                       geaendert   -
//-                 - GetListSameContractNo()                   geaendert   -
//-                 - ShowListSameContractNoList()              geaendert   -
//-                 - GetListContracts()                        geaendert   -
//-                 - ListContracts()                           geaendert   -
//-                 - OwnHtmlBody()                             geaendert   -
//-                 - case WITHOUT_PMSC_CONTRACTS   zugefuegt               -
//-              6.02.2018 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             14.02.2018 - B. Fischer                                     -
//-                 - GetListContracts()                        geaendert   -
//-             28.02.2018 - B. Fischer                                     -
//-                 - GetListContracts()                        geaendert   -
//-                 - MyGetInvoiceFilename()                    zugefuegt   -
//-             20.03.2018 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             26.04.2018 - B. Fischer                                     -
//-                 - OwnHtmlBody()                             geaendert   -
//-              4.05.2018 - B. Fischer                                     -
//-                 - SelectCharterer()                         geaendert   -
//-             15.05.2018 - B. Fischer                                     -
//-                 - Mode ppl zugefuegt PrintPriceListe() eingebunden      -
//-             18.06.2018 - B. Fischer                                     -
//-                 - OwnHtmlBody()                             geaendert   -
//-             20.06.2018 - B. Fischer                                     -
//-                 - GetAccess4() -> LIB                                   -
//-             31.07.2018 - B. Fischer                                     -
//-                 - Mode 'uncom' eingefuehrt                              -
//-                 - UncompleteContract()                      zugefuegt   -
//-                 - ListContracts()                           zugefuegt   -
//-              4.10.2018 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-                 - ContractsTempSave()                       geaendert   -
//-             24.01.2019 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-             17.04.2019 - B. Fischer                                     -
//-                 - ContractsSave()                           geaendert   -
//-             17.05.2019 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             20.05.2019 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             26.06 - 3.07.2019 - B. Fischer                              -
//-                 - SelectWaIo()                              zugefuegt   -
//-                 - DateFilter()                              geaendert   -
//-                 - $nRegFilterId zugefuegt                               -
//-                 - ShowListSameContractNoList()              geaendert   -
//-                 - ListContracts()                           geaendert   -
//-                 - GetListSameContractNo()                   geaendert   -
//-                 - CheckContractData()                       geaendert   -
//-                 - ContractsSave()                           geaendert   -
//-                 - ContractsTempSave()                       geaendert   -
//-                 - GetUsedContractTerms()                    geaendert   -
//-                 - GetContractData()                         geaendert   -
//-                 - ContractsOut()                            geaendert   -
//-                 - OwnHtmlBody()                             geaendert   -
//-                 - GetPmsc()                                 geaendert   -
//-                 - CheckTermsByCompanyId()                   geaendert   -
//-                 - SelectReeder()                            geaendert   -
//-             10.07.2019 - B. Fischer                                     -
//-                 - OwnHtmlBody()                             geaendert   -
//-             24.07.2019 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             27.08.2019 - B. Fischer                                     -
//-                 - OwnHtmlBody()                             geaendert   -
//-             28.08.2019 - B. Fischer                                     -
//-                 - GetShipManagerOceanRegionBySmId()         eingebunden -
//-                 - SelectReeder()                            geaendert   -
//-             23.09.2019 - B. Fischer                                     -
//-                 - OwnHtmlBody()                             geaendert   -
//-             20.11.2019 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-                 - JS:ViewTextTemplates()                    geaendert   -
//-                 - JS:OpenTerms()                            geaendert   -
//-                 - GetTextTemplateText()                     geaendert   -
//-              5.03.2020 - B. Fischer                                     -
//-                 - ContractsOut()                            geaendert   -
//-             16.03.2020 - B. Fischer                                     -
//-                 - ContractsTempSave()                       geaendert   -
//---------------------------------------------------------------------------


define('AUTOSUGGEST', true);                                        // Autosuggest einbinden
define('XBTOOLTIP',   true);                                        // XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractsOut();
CancelFilter();
CheckContractData();
CheckTermsByCompanyId();
ConcludeContract();
ContractCancelation();
ContractsSave();
ContractsTempSave();
CreateContractID();
CreateSortOptions();
DateFilter();
DeclineContract();
GetAccess4();
GetChartererNameById();
GetContractData();
GetLastSCNoFromContracts();
GetListContracts();
GetListSameContractNo();
GetNotExpiredAccessByContractId();
GetPmsc();
GetPricingTerms();
GetSameContractIDs();
GetTermCompany();
GetTextTemplateText();
GetTmpContracts();
GetTmpPmsc();
GetTmpViaPorts();
GetUsedContractTerms();
GetViaPorts();
ListContracts();
LockContract();
LockFixContract();
MakeAutoVesselSelect();
MyGetInvoiceFilename();
OwnHtmlBody();
OwnHtmlHeader();
OwnHtmlTabHeader();
RemoveTempContract();
ReopenContract();
SelectReeder();
SelectRegion();
SelectUseCondition();
SelectWaIo();
ShowListSameContractNoList();
SetApprovedDeclinedByPmsc();
SetzeContractsMitSameContrIdWithdrawn();
TmpContracts();
UncompleteContract();
WithdrawnContract();

*/


require_once ('lib/constant.php');                                  // Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');                                    // Lib Funktionen
require_once ('lib/functions.php');                                 // Lib Funktionen
require_once ('lib/email.php');                                     // Lib Funktionen

require_once ('lib/InvoiceFunctions.php');                          // Lib Funktionen fuer Invoice
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_InvoiceDetailsPdf.php');                      // Klasse PDF fuer Invoice Details


$bSqlExecAUS = false;                                               // speichern der Datensaetze (Global)
$bEmailAUS   = false;                                               // email versand(Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung      = $_SESSION['Auth'];                            // Berechtigungsarray
$nMenuID            = $_GET['B'];                                   // MenuID
$nBerID             = -1;                                           // BerechtigungsID
$sName              = "Contracts";                                  // Name HTML Funktion
$sJSFileName        = "Contracts";                                  // JavaScript File
$sBodyJSFileName    = "wz_tooltip";                                 // JavaScript File
$sHelpFile          = "Contracts";                                  // Hilfedatei
$sOriginalFile      = basename(__FILE__);                           // Original Filename
$sMode              = $_GET['mode'];                                // Modus uebernehmen
$sStep              = $_GET['step'];                                // Blaetterfunktion
$sCoId              = $_GET['key'];                                 // DatDebugArray($aMsg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aMsg");ensatznummer
$sTitle             = "Contract";                                   // Fenstertitel
$bBack              = true;                                         // Ruecksprung / close
$bExport            = false;                                        // Export -> csv File
$bDeb               = false;                                        // Debugschalter
$sMsg               = "";                                           // Fehlernachrichten
$nCancelFilter      = 0;                                            // Cancelfilter
$nDefIdx            = 1;                                            // Default Index
$nReOpenId          = 0;                                            // Contract ID Reopen
$nCwdId             = 0;                                            // Contract Withdrawn ID
$nDecId             = 0;                                            // Contract Decline ID
$nConId             = 0;                                            // Contract Conclude ID
$nOldList           = 0;                                            // Alte Liste bei Listenwechsel
$sDbOrder           = "";                                           // Sort Option
$nTogglePmscNoPmsc  = -1;                                           // Schalter PMSC / NO PMSC
$sStartDate         = date('d.m.Y', mktime(0, 0, 0, (date("m") - 6), date("d"), date("Y")));    // Heute - 6 Monat als Timestamp
$aAccess4           = [];                                      // Leeres Array Access for
$nRegFilterId       = 0;                                            // Region Filder Default 0

//DebugArray($_SESSION, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - _SESSION", DEBUG_LOGFILE);


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
    die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData  = GetUserDetailsByUserId($_SESSION['UID']);             // Userdaten in Array ablegen
//DebugArray($aUserData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aUserData", DEBUG_LOGFILE); // Debugausgabe des Arrays
$sRoleID    = $_SESSION['Role'];                                    // Role ID merken

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
    $nReederID = $aUserData[$nDefIdx]['fk_company'];
if ($sRoleID == CLIENT_PMSC)
    $nReederID = 0;

//---
//- HTML Ueberparameter auswerten
//---
$_GET['df'] == "undefined"      ? $_GET['df'] = ""      : "";       // Es gibt Browser, die setzen einfach undefined
$_GET['dt'] == "undefined"      ? $_GET['dt'] = ""      : "";       //      i.E. Chromium
$_GET['orderby'] == "undefined" ? $_GET['orderby'] = "" : "";

isset($_GET['cf'])      && $_GET['cf']      != ""   ? $nCancelFilter     = $_GET['cf']      : "";                               // Cancel Filter
isset($_GET['cl'])      && $_GET['cl']      == "0"  ? $bBack             = false            : $bBack            = true;         // Back Button (Close / Back)
isset($_GET['CoId'])    && $_GET['CoId']    != ""   ? $sCoId             = $_GET['CoId']    : "";                               // Contract ID (Lang Form)
isset($_GET['CRep'])    && $_GET['CRep']    != ""   ? $nBack2Report      = $_GET['CRep']    : $nBack2Report     = "";           // Kommt aus Report ?
isset($_GET['df'])      && $_GET['df']      != ""   ? $sDateFrom         = $_GET['df']      : $sDateFrom        = $sStartDate;  // Start Date
isset($_GET['dt'])      && $_GET['dt']      != ""   ? $sDateTo           = $_GET['dt']      : $sDateTo          = "";           // Bis Date
isset($_GET['fix'])     && $_GET['fix']     == "1"  ? $bLockFix          = true             : $bLockFix         = false;        // Lock
isset($_GET['l'])       && $_GET['l']       == "1"  ? $bLock             = true             : $bLock            = false;        // Lock
isset($_GET['li'])      && $_GET['li']      != ""   ? $nList             = $_GET['li']      : $nList            = 0;            // Listen Mode
isset($_GET['mfrm'])    && $_GET['mfrm']    != ""   ? $nMfRemove         = $_GET['mfrm']    : $nMfRemove        = 0;            // Mission Folder remove
isset($_GET['p'])       && $_GET['p']       == "1"  ? $bPricing          = true             : $bPricing         = false;        // Pricing
isset($_GET['rv'])      && $_GET['rv']      != ""   ? $nRemoveTmpCtrId   = $_GET['rv']      : $nRemoveTmpCtrId  = 0;            // Remove Tmp Contract ID
isset($_GET['sm'])      && $_GET['sm']      != ""   ? $nReederID         = $_GET['sm']      : "";                               // Reeder ID
isset($_GET['st'])      && $_GET['st']      == "1"  ? $bStart            = true             : $bStart           = false;        // Start
isset($_GET['SCNo'])    && $_GET['SCNo']    != ""   ? $nSCNo             = $_GET['SCNo']    : $nSCNo            = 0;            // Same Contract No
isset($_GET['sw'])      && $_GET['sw']      != ""   ? $sWho              = $_GET['sw']      : $sWho             = "";
isset($_GET['ul'])      && $_GET['ul']      != ""   ? $sUnlock           = $_GET['ul']      : $sUnlock          = "";           // Unlock
isset($_GET['tp'])      && $_GET['tp']      != ""   ? $nTogglePmscNoPmsc = $_GET['tp']      : "";                               // Toggle Pmsc / No Pmsc

isset($_GET['orderby']) && $_GET['orderby'] != ""   ? $sDbOrder .= $_GET['orderby']         : $sDbOrder         .= "c.SCNo DESC";   // DB Order

isset($_GET['cwd'])     && $_GET['cwd']     != ""   ? $nCwdId       = SecureInput($_GET['cwd'])     : "";
isset($_GET['dec'])     && $_GET['dec']     != ""   ? $nDecId       = SecureInput($_GET['dec'])     : "";
isset($_GET['con'])     && $_GET['con']     != ""   ? $nConId       = SecureInput($_GET['con'])     : "";
isset($_GET['rewdr'])   && $_GET['rewdr']   != ""   ? $nReOpenId    = SecureInput($_GET['rewdr'])   : "";
isset($_GET['redec'])   && $_GET['redec']   != ""   ? $nReOpenId    = SecureInput($_GET['redec'])   : "";
isset($_GET['recon'])   && $_GET['recon']   != ""   ? $nReOpenId    = SecureInput($_GET['recon'])   : "";
isset($_GET['RF'])      && $_GET['RF']      != ""   ? $nRegFilterId = SecureInput($_GET['RF'])      : 0;

isset($_POST['CompanyID'])  && $_POST['CompanyID']  != "" ? $nCompanyID     = SecureInput($_POST['CompanyID'])  : $nCompanyID = GetCompanyIdByUserId($_SESSION['UID']);
isset($_POST['CoId'])       && $_POST['CoId']       != "" ? $sCoId          = SecureInput($_POST['CoId'])       : "";
isset($_POST['cDbId'])      && $_POST['cDbId']      != "" ? $nCDBID         = SecureInput($_POST['cDbId'])      : "";       // Contract DB ID
isset($_POST['cf'])         && $_POST['cf']         != "" ? $nCancelFilter  = SecureInput($_POST['cf'])         : "";
isset($_POST['DateFrom'])   && $_POST['DateFrom']   != "" ? $sDateFrom      = SecureInput($_POST['DateFrom'])   : ""; //$sDateFrom  = $sStartDate;
isset($_POST['DateTo'])     && $_POST['DateTo']     != "" ? $sDateTo        = SecureInput($_POST['DateTo'])     : ""; //$sDateTo        = "";
isset($_POST['reeder'])     && $_POST['reeder']     != "" ? $nReederID      = SecureInput($_POST['reeder'])     : "";
isset($_POST['RegFilter'])  && $_POST['RegFilter']  != "" ? $nRegFilterId   = SecureInput($_POST['RegFilter'])  : "";

isset($_POST['li'])         && $_POST['li']         != ""  && $nList == 0   ? $nList        = SecureInput($_POST['li']) : "";
isset($_POST['ApproveDeclineByPmsc']) && $_POST['ApproveDeclineByPmsc'] != "" ? $nApproveDeclineByPmsc  = SecureInput($_POST['ApproveDeclineByPmsc']) : $nApproveDeclineByPmsc = 0;


//---
//- Approved Declined By Pmsc setzen
//---
if ($nApproveDeclineByPmsc > 0)
    SetApprovedDeclinedByPmsc($nApproveDeclineByPmsc);


//---
//- Temp Session fuer EIN Contract ?  Berechtigungen anpassen
//---
if (($_SESSION['TmpShow'] == 1) &&
    ((isset($_SESSION['TmpContract']) && $_SESSION['TmpContract'] != "")))
{
    if ($_SESSION['OnlyProposedList'] == 0)                         // Contract Anzeigen - Tmp Show Access
    {
        $aTmpContractData       = GetContractTmpShowDatenByContractId($_SESSION['TmpContract']);
        $nCtrStatWithdrawn      = ($aTmpContractData[$nDefIdx]['Withdrawn']         != "")  ? true  : false;
        $nCtrStatDeclineBySo    = ($aTmpContractData[$nDefIdx]['DeclinedBySo']      != "")  ? true  : false;
        $nCtrStatDeclideByPmsc  = ($aTmpContractData[$nDefIdx]['DeclinedByPmsc']    != "")  ? true  : false;
        $nCtrStatConcludeByPmsc = ($aTmpContractData[$nDefIdx]['ConcludedByPmsc']   != "")  ? true  : false;
        $nCtrStatConcludeBySo   = ($aTmpContractData[$nDefIdx]['ConcludedBySo']     != "")  ? true  : false;

        if ((($nCtrStatConcludeByPmsc == true) &&
            ($nCtrStatConcludeBySo == true)) ||
            (($nCtrStatDeclideByPmsc == true) ||
             ($nCtrStatDeclineBySo == true) ||
             ($nCtrStatWithdrawn == true)))
            $nList = CONCLUDED_CONTRACTS;
        else
            $nList = PROPOSED_CONTRACTS;

        $sCoId = $_SESSION['TmpContract'];
        $bBack = false;
    }
    else                                                            // Propose Liste Anzeigen - Tmp Show Access
    {
        $nSCNo = GetScnoByContractId($_SESSION['OnlyProposedList']);
        //ProtocN("Contracts: nSCNo", $nSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $nList = PROPOSED_CONTRACTS;
        $sDateFrom = GetDateCreateContract($_SESSION['OnlyProposedList']);
        //ProtocN("Contracts: sDateFrom", $sDateFrom, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $sCoId = "";
    }
}


//---
//- Contract DB ID aus Contract ID ermitteln
//---
if (($nCDBID == "") &&                                              // Keine Contract DB ID
    ($sCoId != "") &&                                               // Contract ID Lange Version vorhanden
    ($nList != TMP_CONTRACTS))                                      // Kein Temp Contract
{
    $sSql = " SELECT ID FROM Contracts WHERE ContractID = '". $sCoId ."';";
    //ProtocN("Conracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();                                             // Neues DB Object
    $aDummy = $db->GetSqlValue($sSql, $nCDBID);                     // Query
    unset($db);                                                     // DB Object zerstoeren
}

// ProtocN("Contracts: nCDBID", $nCDBID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sCoId", $sCoId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: nReederID", $nReederID, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: nList", $nList, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: nRegFilterId", $nRegFilterId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

//---
//- Contract without PMSC schalten
//-     - pruefen, ob Wechsel zwischen MIT PMCS / Ohne PMCS berechtigt
//-     - Nur neue Contracte (und noch keine Contract ID) und wenn Berechtigt wird Toggle angezeigt
//-     - Wenn ein wechsel mit Toggle durchgefuehrt wurde, nCtrWithoutPmsc setzen
//-     - Wenn save durchfuehrt wurde, wird nCtrWithoutPmsc aus Post Daten ueberschrieben
//--
//ProtocN("Contracts: nTogglePmscNoPmsc", $nTogglePmscNoPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$nCtrWithoutPmsc = IsWithoutPmsc($sRoleID, $nReederID, $nCDBID, $nList, $sCoId);    // Mit / Ohne Pmsc Beteiligung
$bShowPmscToggle = ($nList == NEW_VOYAGE)  && ($nCtrWithoutPmsc == 1) && ($nCDBID == "") ? true : false;
//ProtocN("Contracts: nCtrWithoutPmsc", $nCtrWithoutPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$nCtrWithoutPmsc = $nTogglePmscNoPmsc > -1 ? $nTogglePmscNoPmsc : $nCtrWithoutPmsc;
//ProtocN("Contracts: nTogglePmscNoPmsc", $nTogglePmscNoPmsc, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//ProtocN("Contracts: nCtrWithoutPmsc nach Toggle", $nCtrWithoutPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$nCtrWithoutPmsc = ($sMode == "save") ? SecureInput($_POST['CtrWithoutPmsc']) : $nCtrWithoutPmsc;
//ProtocN("Contracts: nCtrWithoutPmsc nach Toggle SAVE", $nCtrWithoutPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


if ($nList == NEW_VOYAGE)
{
    if ($sMode == "save")
    {
        $nWa     = SecureInput(sqlPrepareNumber($_POST['Westafrica'], "0"));
        $nIo     = SecureInput(sqlPrepareNumber($_POST['IndianOcean'], "0"));
        $nRegFilterId = $nWaIoRegion = $nWa == 1 ? WESTAFRICA : ($nIo == 1 ? INDIANOCEAN : 0);
    }
    else
    {
        //ProtocN("Contracts: nRegFilterId", $nRegFilterId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $aSmReg = GetShipManagerOceanRegionBySmId($nReederID);
        //DebugArray($aSmReg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aSmReg", DEBUG_LOGFILE);   // Debugausgabe des Arrays

        if (($aSmReg[$nDefIdx]['Westafrica'] == 1) && ($aSmReg[$nDefIdx]['IndianOcean'] == 1))
        {
            $nWaIoRegion = $nRegFilterId;
        }
        elseif (($aSmReg[$nDefIdx]['Westafrica'] == 1) && ($aSmReg[$nDefIdx]['IndianOcean'] == 0))
        {
            $nWaIoRegion = WESTAFRICA;
            $nRegFilterId = WESTAFRICA;
        }
        elseif (($aSmReg[$nDefIdx]['Westafrica'] == 0) && ($aSmReg[$nDefIdx]['IndianOcean'] == 1))
        {
            $nWaIoRegion = INDIANOCEAN;
            $nRegFilterId = INDIANOCEAN;
        }
        else
            $nWaIoRegion = $nRegFilterId;
    }
}
else
{
    $nWaIoRegion = $nCDBID ? GetOceanRegionByContractId($nCDBID): null;                 // Ocean Region aus Contract lesen
    //ProtocN("Contracts: nWaIoRegion", $nWaIoRegion, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
}

//  ProtocN("Contracts: nRegFilterId", $nRegFilterId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: nWaIoRegion", $nWaIoRegion, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Tmp Arg Array erstellen
//---
$aTmpArg['CoId']            = $sCoId;
$aTmpArg['cDbId']           = $nCDBID;
$aTmpArg['CompanyID']       = $nCompanyID;
$aTmpArg['CancelFilter']    = $nCancelFilter;
$aTmpArg['Back2Report']     = $nBack2Report;
$aTmpArg['DbOrder']         = $sDbOrder;
$aTmpArg['ReederId']        = $nReederID;
$aTmpArg['SCNo']            = $nSCNo;
$aTmpArg['df']              = $sDateFrom;
$aTmpArg['dt']              = $sDateTo;
$aTmpArg['CtrWithoutPmsc']  = $nList == TMP_CONTRACTS ? $nCtrWithoutPmsc : ($nTogglePmscNoPmsc < 0 ? 0 : $nCtrWithoutPmsc);
$aTmpArg['WaIoRegion']      = $nWaIoRegion;


//---
//- Modus auswerten
//---
switch ($nList)
{
    case NEW_VOYAGE:                                                // 1
        $sCoId = "";
        $sTitle = "New Transit";
        break;

    case CONTRACTED_VOYAGES:                                        // 3
    case PROPOSED_CONTRACTS:                                        // 3
        $sTitle = "Proposed Transits";
        break;

    case CONCLUDED_CONTRACTS:                                       // 4
        if ($nCancelFilter == 5)
            $sTitle = "Declined Contracts";
        else
            $sTitle = "Concluded Contracts";
        break;

    case DECLINED_CONTRACTS:                                        // 5
        $sTitle = "Declined Contracts";
        break;

    case ACCEPTED_CONTRACTS:                                        // 6
        $sCoId = "";
        $sTitle = "Accepted contracts";
        break;

    case COMPLETED_CONTRACTS:                                       // 7
        $sTitle = "Completed Contracts";
        break;

    case TMP_CONTRACTS:                                             // 10
        $sTitle = "Draft Transits";
        break;

    case WITHOUT_PMSC_CONTRACTS:                                    // 11
        $nList = CONCLUDED_CONTRACTS;
        $nOldList = WITHOUT_PMSC_CONTRACTS;
        $aTmpArg['CancelFilter'] = WITHOUT_PMSC_CONTRACTS;
        $aTmpArg['OldList'] = WITHOUT_PMSC_CONTRACTS;
        $sTitle = "Transit";
        break;

    default:
        die();
        break;
} // switch

if (($sMode == "edit") && ($nList == CONCLUDED_CONTRACTS))
    $sMode = "edit_concluded";

if (($sMode == "rtc") &&                                            // Remove Tmp Contract
    ($nList == TMP_CONTRACTS) &&                                    //      + Tmp Contract
    ($nRemoveTmpCtrId > 0))                                         //      + Tmp Contract ID vorhanden
    $sMsg = RemoveTempContract($nRemoveTmpCtrId);

if ($sMode == "tsv")                                                // Mode Temp Save
{
    $aMsg = ContractsTempSave($_POST, $_GET, $aUserData, SecureInput($_GET['tsn']), $sCoId, $nWaIoRegion);  // Temporaer speichern

    if ($aMsg['Err'] == "")
        $sMsg = $aMsg['Err'];

    if ($sMsg == "")
        $sMsg = $aMsg['Warn'];
}

if ($sMode == "save")                                               // Daten speichern
{
    $aMsg = ContractsSave($_POST, $_GET, $aUserData, $sCoId, $nList);       // Aenderungen speichern
    //DebugArray($aMsg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aMsg", DEBUG_LOGFILE);   // Debugausgabe des Arrays

    if ($aMsg['Err'] == "")
    {
        if (($sMsg == "") && ($nList == NEW_VOYAGE))
        {
            if (SecureInput($_POST['CtrWithoutPmsc']) == 0)
            {
                $nList = PROPOSED_CONTRACTS;
                $sTitle = "Proposed Transits";
            }
            else
            {
                $nList = WITHOUT_PMSC_CONTRACTS;
                header("Location:ContractsWP.php?B=".$nMenuID."&li=".WITHOUT_PMSC_CONTRACTS);
            }
        }
    }
    else
    {
        //DebugArray($aMsg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aMsg", DEBUG_LOGFILE);   // Debugausgabe des Arrays
        $sMsg = $aMsg['Err'];
        $nWa     = SecureInput(sqlPrepareNumber($_POST['Westafrica'], "0"));
        $nIo     = SecureInput(sqlPrepareNumber($_POST['IndianOcean'], "0"));
        $nWaIoRegion     = $nWa == 1 ? WESTAFRICA : ($nIo == 1 ? INDIANOCEAN : 0);
        $aTmpArg['WaIoRegion'] = $nWaIoRegion;
        //DebugArray($aTmpArg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTmpArg", DEBUG_LOGFILE); // Debugausgabe des Arrays
    }

    if ($sMsg == "")
        $sMsg = $aMsg['Warn'];

    if ($nList == TMP_CONTRACTS)
    {
        if (SecureInput($_POST['CtrWithoutPmsc']) == 0)
        {
            $nList = PROPOSED_CONTRACTS;
            $sTitle = "Proposed Transits";
            $sCoId = "";
        }
        else
        {
            $nList = WITHOUT_PMSC_CONTRACTS;
            header("Location:ContractsWP.php?B=".$nMenuID."&li=".WITHOUT_PMSC_CONTRACTS);
        }
    }
}

if ($sMode == "cwd")
{
    SecureInput($_POST['WithdrawnChange'] == "1") ? InsertContractLastAction($nCwdId, "Contract Withdrawn") : "";
    SetzeContractsMitSameContrIdWithdrawn($nCwdId, "SO", 2);
}

if ($sMode == "cwdscno")
{
    SecureInput($_POST['WithdrawnChange'] == "1") ? InsertContractLastAction($nCwdId, "Contract Withdrawn") : "";
    SetzeContractsMitSameContrIdWithdrawn($nCwdId, "SO", 1, $nSCNo);
}

if ($sMode == "dec")
{
    SecureInput($_POST['DeclinedSoChange'] == "1")   ? InsertContractLastAction($nDecId, "Contract Declined by Ship Manager") : "";
    SecureInput($_POST['DeclinedPmscChange'] == "1") ? InsertContractLastAction($nDecId, "Contract Declined by PMSC")       : "";
    $sMsg = DeclineContract($nDecId, $sWho);
}

if ($sMode == "con")                                                // Conclude contract
{
    SecureInput($_POST['ConcludeSoChange'] == "1")   ? InsertContractLastAction($nConId, "Contract Concluded by Ship Manager") : "";
    SecureInput($_POST['ConcludePmscChange'] == "1") ? InsertContractLastAction($nConId, "Contract Concluded by PMSC")       : "";
    $nPricingId = $_POST['ConcludeWithProposal'] == "" && $_POST['ConcludeWithPricingId'] != "" ? SecureInput($_POST['ConcludeWithProposal']) : SecureInput($_POST['ConcludeWithProposal']);
    $sMsg = ConcludeContract($nConId, $sWho, $nPricingId, $sCoId, $sRoleID, $nList);
}

if ($sMode == "ppl")
    PrintPriceListe($nCDBID, $nSCNo);

if (($sMode == "rewdr") ||
    ($sMode == "redec") ||
    ($sMode == "recon"))
    $sMsg = ReopenContract($nReOpenId, $sMode);

if ($sMode == "uncom")
{
    UncompleteContract($nCDBID);
    $sCoId = "";
}

$sMode == "can" ? $bCancelContract = true : $bCancelContract = false;


//---
//- JavaScript
//---
$sJs =  "
            var nLfdPortNr = 2;
            var nLfdStateNr = 4;

            function funOrderTab(s_spalte, sFilter, sShow, sAddStr)
            {
                document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&li=". $nList ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&a='+sShow+sAddStr+'';
                document.data.submit();
            }  // funOrderTab()

        ";


//---
//- HTML Ausgabe
//---
OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);       // HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sRoleID, $sName, $sTitle, $sMode, $nList, $sCoId, $sOriginalFile, $sHelpFile, $sMsg, "", $sBodyJSFileName, $bBack, $bPricing, $aTmpArg);

if (($nList == NEW_VOYAGE) &&                                       // Neuer Contract
    ($nWaIoRegion == 0))                                            //  noch ohne Region
{
    HtmlBodyFoot($sName);                                           // Body Ende
    HtmlFoot($sName);                                               // HTML Seitenende (lib)
    die();                                                          // Anzeige beenden
}

$nTabs = 12;
HtmlEmptyTabColums($nTabs, "ohne_rahmen");
HTMLSpaceline("ohne_rahmen", $nTabs, 1, 15);                        // Leerzeile ausgeben (Abstand)
HtmlTrOpen();

if ((($sRoleID == CLIENT_MRQ) ||                                    // MRQ
     ($sRoleID == CLIENT_PMSC)) &&                                  // PMSC
     ($sCoId == "") &&                                              // Contract ID leer
     ($nList != NEW_VOYAGE) &&                                      // Nur auf der Listenseite
     ($nSCNo == 0))                                                 // Keine Same Contract No
        SelectReeder($nMenuID, $nReederID, $nList, $nCancelFilter, $nCtrWithoutPmsc, $nRegFilterId);    // Reeder auswaehlen


//---
//- Eigener Daten-/Tabellenbereich
//---
// ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sCoId", $sCoId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: nCDBID", $nCDBID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: nMenuID", $nMenuID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: nSCNo", $nSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

$aAccess4 = GetAccess4($nCompanyID);
//DebugArray($aAccess4, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aAccess4", DEBUG_LOGFILE);


if (($sCoId == "") && ($nList != NEW_VOYAGE))                       // Proposed oder Contracted Contracts
{
// ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sCoId", $sCoId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if (($nList == DECLINED_CONTRACTS) &&                           // Filter nur in Concluded Contracts
        ($nSCNo == 0))
        CancelFilter($nList, $nMenuID, $nCancelFilter, $nReederID); // Cancel Filter anzeigen

    if ($nSCNo == 0)                                                // Keine Same Contract No
    {
        //ProtocN("Contracts: nRegFilterId", $nRegFilterId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        DateFilter($nList, $sMode, $nMenuID, $sRoleID, $nCancelFilter, $nReederID, $sDateFrom, $sDateTo, $nRegFilterId);    // Filter anzeigen
    }

    HtmlTrClose();                                                  // TR schliessen

    if ($nList == TMP_CONTRACTS)                                    // TMP Contracts ?
    {
        if ($nReederID > 0)                                         // Reeder ID vorhanden
            TmpContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nCompanyID, $sRoleID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder);
    }
    else                                                            // Echte Contracts
    {
        ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nList, $nCompanyID, $aAccess4, $sRoleID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder, $nSCNo, $nBack2Report, $nCtrWithoutPmsc, $nRegFilterId);
    }
}
elseif ($nList > 0)                                                 // List vorhanden
{
    HtmlTrClose();                                                  // TR schliessen
    ContractsOut($aBerechtigung, $nBerID, $nMenuID, $nCompanyID, $aAccess4, $sRoleID, $sOriginalFile, $_POST, $sMode, $sMsg, $sStep, $nList, $sCoId, $nCDBID, $bBack, $bPricing, $bCancelContract, $nCancelFilter, $aUseContract, $nReederID, $nBack2Report, $nCtrWithoutPmsc, $bShowPmscToggle, $nTogglePmscNoPmsc, $nOldList, $nRegFilterId, $aTmpArg);
}


//---
//- HTML End Bereich erzeugen
//---
if ($bExport == false)
{
    HtmlBodyFoot($sName);                                           // Body Ende
    HtmlFoot($sName);                                               // HTML Seitenende (lib)
}



//---
//- Funktionen ----------------------------------------
//---

//---------------------------------------------------------------------------
//- Name        :   ContractsOut                                            -
//- Descript    :   Ausgabe der Datenerfassungsmaske fuer Contract Daten    -
//- Args        :   (array)  $aBerechtigung     - Berechtigungsarray        -
//-                 (int)    $nBerID            - Berechtigungs ID          -
//-                 (int)    $nMenuID           - Menue ID                  -
//-                 (int)    $nCompanyID        - Company ID                -
//-                 (array)  $aAccess4          - Access for                -
//-                 (string) $sRoleID           - Role ID                   -
//-                 (array)  $sOriginalFile     - Dieses php file           -
//-                 (array)  $aPostData         - POST Daten                -
//-                 (string) $sMode             - Modus                     -
//-                 (string) $sMsg              - Message                   -
//-                 (string) $sStep             - Blaetterfunktion          -
//-                 (int)    $nList             - Listenart                 -
//-                 (string) $sCoId             - Contract ID               -
//-                 (int)    $nCDBID            - Datenbank ID              -
//-                 (bool)   $bBack             - Ruecksprung / close       -
//-                 (bool)   $bPricing          - Pricing                   -
//-                 (bool)   $bCancelContract   - Contract canceln          -
//-                 (int)    $nCancelFilter     - Cancel Filter             -
//-                 (array)  $aUseContract      - Use Contract Array        -
//-                 (int)    $nReederID         - Reeder ID                 -
//-                 (int)    $nBack2Report      - Zurueck zu Status Report  -
//-                 (int)    $nCtrWithoutPmsc   - Ohne PMSC und Abrechnung  -
//-                 (int)    $nOldList          - Alte Listenart            -
//-                 (int)    $nRegFilterId      - Regionen Filter           -
//-                 (array)  $aTmpArg           - Temp Argumentenliste      -
//- Ret-Values  :   keine (void)                                            -
//- created     :   30.11.2012 - B. Fischer                                 -
//- change      :   11.12.2012 - B. Fischer                                 -
//-                     - IMO Laenge auf max 7 festgelegt                   -
//-                     - Voyage start + end (ETA) aus Erfassung raus       -
//-                     - Vessel Detailsanzeige verschoben                  -
//-                 12.12.2012 - B. Fischer                                 -
//-                     - Terms angebunden + dyn. Editfelder neu aufbereitet-
//-                     - GetTermsByCompanyId() eingebunden                 -
//-                 13.12.2012 - B. Fischer                                 -
//-                     - GetViaPorts() eingebunden + Via Ports Erfassung   -
//-                 19.12.2012 - B. Fischer                                 -
//-                     - Freitext fuer additional travel data zugefuegt    -
//-                     - Contract Erzeuger anzeigen                        -
//-                     - GetTermsById() eingebunden + TermIDs speichern    -
//-                 20.12.2012 - B. Fischer                                 -
//-                     - Berechnung der Onboard Zeit eingebunden. Hierfuer -
//-                     - CalculateTimeDiff(), DiffTime() eingebunden       -
//-                 21.12.2012 - B. Fischer                                 -
//-                     - Mandatory Fields gekennzeichnet                   -
//-                     - Bei fehlenden Werten nach Save, Felder mit        -
//-                         bisherigen Eingaben wieder vorbelegen           -
//-                 27.12.2012 - B. Fischer                                 -
//-                     - Vertragsbuttons zugefuegt                         -
//-                     - Withdrawn eingebunden                             -
//-                 11.01.2013 - B. Fischer                                 -
//-                     - JS:ContractDateOk() eingebunden                   -
//-                     - JS:CheckContractDate() eingebunden                -
//-                     - nTabIndex fuer Eingabefeld Reihenfolge eingebunden-
//-                 14.01.2013 - B. Fischer                                 -
//-                     - Atd1 in ActFreeboard geaendert                    -
//-                     - Atd2 in ActSpeed geaendert                        -
//-                     - Atd3 in ActInformation geaendert                  -
//-                     - Layout Term Buttons umgestellt                    -
//-                     - Atd4 - 8 rausgenommen                             -
//-                 16.01.2013 - B. Fischer                                 -
//-                     - FlagState als Input Feld ausgelegt                -
//-                     - PMSC Daten bleiben bei SaveFehler erhalten        -
//-                 17.01.2013 - B. Fischer                                 -
//-                     - Conclude, Decline, Withdrawn logik eingefuegt     -
//-                     - JS:ContractConcluded() eingebunden                -
//-                     - JS:ContractDeclined()  eingebunden                -
//-                     - JS:ContractWithdrawn() eingebunden                -
//-                     - JS:ContractReOpen() eingebunden                   -
//-                  7.03.2013 - B. Fischer                                 -
//-                     - Button Pricing Details neben MRQ Terms gesetzt    -
//-                  8.03.2013 - B. Fischer                                 -
//-                     - Specific Modifications Button in gruen wenn Terms -
//-                         vorliegen und Tooltip auf Button gelegt.        -
//-                 19.04.2013 - B. Fischer                                 -
//-                     - Contract Statements zugefuegt                     -
//-                  7.05.2013 - B. Fischer                                 -
//-                     - Bei New Contracts, keine Statements               -
//-                     - Via Port Name mit none vorbelegt                  -
//-                     - Edit laesst nur Notice Aenderung zu               -
//-                     - Ueberpruefung der Schreibberechtigung eingebunden -
//-                  8.05.2013 - B. Fischer                                 -
//-                     - Contract Creator anzeigen                         -
//-                 31.05.2013 - B. Fischer                                 -
//-                     - Pricing Buttons umgestellt (mehrere Buttons)      -
//-                  3.06.2013 - B. Fischer                                 -
//-                     - StateCaptStandByHours + StatePmscStandByHours     -
//-                         in Statement zugefuegt                          -
//-                  4.06.2013 - B. Fischer                                 -
//-                     - StateCaptStandByDate + StateCaptStandByTime  und  -
//-                     - StatePmscStandByDate + StatePmscStandByDate       -
//-                         neu in Statement zugefuegt                      -
//-                     - StatePmscHours -> StatePmscOnBoardHours geaendert -
//-                     - StateCaptHours -> StateCaptOnBoardHours geaemdert -
//-                  1.07.2013 - B. Fischer                                 -
//-                     - Dropdown Label "Boarding region" umbenannt in     -
//-                         "Select PMSC"                                   -
//-                  5.07.2013 - B. Fischer                                 -
//-                     - JS:ActivateConcludeButton() eingebunden           -
//-                     - Dropdown fuer Conclude Proposol (Auswahl aktiviert-
//-                         den Conclude Button)                            -
//-                  8.07.2013 - B. Fischer                                 -
//-                     - Add Proposal Button nur bei Propose Contracts     -
//-                  9.07.2013 - B. Fischer                                 -
//-                     - Bei Concluded Contracts, Proposal Buttons einge-  -
//-                         faerbt. Concluded Proposal gruen, ungueltiges   -
//-                         Proposal rot                                    -
//-                 11.07.2013 - B. Fischer                                 -
//-                     - GetContractSpecTermsOpenStatus() eingebunden      -
//-                         Sperren des Conclude Buttons, solange noch      -
//-                         unbearbeitete Specific Terms vorhanden sind     -
//-                 12.07.2013 - B. Fischer                                 -
//-                     - Embarkation Time Update mit $sDate72, $sTime72,   -
//-                         $sDate48, $sTime48, $sDate24 + $sTime24 zugef.  -
//-                 15.07.2013 - B. Fischer                                 -
//-                     - $bAprxUpdateReadonly24 wird 1 Std nach letzter    -
//-                         Aenderung gesperrt                              -
//-                     - ConcludeSoChange, DeclinedSoChange,               -
//-                         WithdrawnChange, ConcludePmscChange +           -
//-                         DeclinedPmscChange  zugefuegt                   -
//-                     - JS:CheckConcludeWithProposal()    eingebunden     -
//-                     - Layout Umstellung. Button Block vor Statements    -
//-                     - ViaPortApxEta zugefuegt                           -
//-                     - Der Conclude Button bleibt fuer PMSC solange      -
//-                         gesperrt, bis der Reeder concluded hat          -
//-                 16.07.2013 - B. Fischer                                 -
//-                     - ReOpenChange zugefuegt                            -
//-                 18.07.2013 - B. Fischer                                 -
//-                     - $_SESSION['TmpShow'] eingebunden                  -
//-                 24.07.2013 - B. Fischer                                 -
//-                     - StatementLockSo + StatementLockPmsc zugefuegt     -
//-                     - StateLockButton eingebunden                       -
//-                 25.07.2013 - B. Fischer                                 -
//-                     - Statement SO + PMSC Standby + Board Zeiten        -
//-                         Schreibgeschuetzt. (Werden berechnet)           -
//-                  8.08.2013 - B. Fischer                                 -
//-                     - StateLockButton eingebunden                       -
//-                 10.10.2013 - Proposal Button bei aktiven Contract       -
//-                                 default in Gelb                         -
//-                 11.10.2013 - B. Fischer                                 -
//-                     - GetGmtTimeDiff() auskommentiert. Zeiten werden    -
//-                         nicht mehr berechnet, sondern in GMT erfasst    -
//-                     - Statements + Embarkation Time Update  nur noch    -
//-                         anzeigen, wenn Contract concluded               -
//-                 21.10.2013 - B. Fischer                                 -
//-                     - ExistProvisionalInvoice() eingebunden             -
//-                 29.10.2013 - B. Fischer                                 -
//-                     - ContractCancelation() eingebunden                 -
//-                  4.11.2013 - B. Fischer                                 -
//-                     - Notice Aenderung auch nach conclude moeglich      -
//-                     - IsTimeSheetLocked()       eingebunden             -
//-                     - $sHinweisSo + $sHinweisPmsc mit Uhrzeit ausgeben  -
//-                 12.11.2013 - B. Fischer                                 -
//-                     - $nCancelFilter zugefuegt                          -
//-                 13.11.2013 - B. Fischer                                 -
//-                     - MRQ Terms mit 3 Buttons anzeigen                  -
//-                 14.11.2013 - B. Fischer                                 -
//-                     - GetNoticeHistory() eingebunden                    -
//-                 26.11.2013 - B. Fischer                                 -
//-                     - Region Data Tab Spalte 'Use the conditions of'    -
//-                         zugefuegt.                                      -
//-                     - Parameter  aUseContract (array) zugefuegt         -
//-                 27.11.2013 - B. Fischer                                 -
//-                     - $nReederID zugefuegt                              -
//-                 16.12.2013 - B. Fischer                                 -
//-                     - Hiddenfield FlagId zugefuegt                      -
//-                 21.01.2014 - B. Fischer                                 -
//-                     - $sFixCost zugefuegt (Contract Lock weil Festpreis -
//-                             und kein Timesheet                          -
//-                 27.01.2014 - B. Fischer                                 -
//-                     - Natiaonality Captain, Officers, Crew zugefuegt    -
//-                     - $sBmp4YesNo zugefuegt                             -
//-                 17.02.2014 - B. Fischer                                 -
//-                     - Vesseldaten Zeile 3 (P&I Daten) eingebunden       -
//-                 20.02.2014 - B. Fischer                                 -
//-                     - Vesseldaten Zeile 3 in Zeile 2 eingebunden +      -
//-                     - Vessel conform in Actual Zeile eingebunden, um    -
//-                         Contract Seite zu kuerzen.                      -
//-                 17.03.2014 - B. Fischer                                 -
//-                     - $sFaYesNo (Fire arms) zugefuegt                   -
//-                 31.03.2014 - B. Fischer                                 -
//-                     - $sDate120 + $sTime120 + $sDate96 + $sTime96       -
//-                             zugefuegt                                   -
//-                  4.04.2014 - B. Fischer                                 -
//-                     - $nBack2Report zugefuegt                           -
//-                 10.06.2014 - B. Fischer                                 -
//-                     - Charterer zugefuegt                               -
//-                 25.07.2014 - B. Fischer                                 -
//-                     - Term Button Text mit Mouseover anzeigen           -
//-                 25.09.2014 - B. Fischer                                 -
//-                     - $sOperationsSo + $sOperationsPmsc zugefuegt       -
//-                  6.10.2014 - B. Fischer                                 -
//-                     - DropOff Point editierbar                          -
//-                 17.12.2014 - B. Fischer                                 -
//-                     - Button TextTemplates in Remarks zugefuegt         -
//-                 19.12.2014 - B. Fischer                                 -
//-                     - Wenn Fehler beim Speichern, Selektion PMSC        -
//-                             wieder zulassen                             -
//-                 23.01.2015 - B. Fischer                                 -
//-                     - Block PMSC Auswahl neu zugefuegt, dafuer          -
//-                         Auswahl Region entfernt                         -
//-                     - Layout entsprechend zur Auswahl geaendert         -
//-                 26.01.2015 - B. Fischer                                 -
//-                     - Block Amended Files zugefuegt                     -
//-                  3.02.2015 - B. Fischer                                 -
//-                     - CheckTermsByCompanyId() eingebunden               -
//-                 10.02.2015 - B. Fischer                                 -
//-                     - TMP_CONTRACTS eingebunden                         -
//-                  3.03.2015 - B. Fischer                                 -
//-                     - $sBmp4YesNo + $sFaYesNo default YES               -
//-                  5.03.2015 - B. Fischer                                 -
//-                     - Mark as Urgent ($sUrgent) zugefuegt               -
//-                 21.05.2015 - B. Fischer                                 -
//-                     - MRQ darf Contract withdrawn                       -
//-                 17.06.2015 - B. Fischer                                 -
//-                     - Edit von Remark fuer MRQ zugelassen               -
//-                 15.07.2015 - B. Fischer                                 -
//-                     - Internal Reference No zugefuegt                   -
//-                 28.07.2015 - B. Fischer                                 -
//-                     - ExistProvisionalInvoice() zu ExistFinalInvoice()  -
//-                         umgebaut.                                       -
//-                 15.09.2015 - B. Fischer                                 -
//-                     - $sOnMouseOver in IMO fuer Vessel Mail/Phone anz.  -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - Operations nicht mehr editierbar                  -
//-                     - nChartererID zugefuegt                            -
//-                     - SelectCharterer() eingebunden                     -
//-                 19.11.2015 - B. Fischer                                 -
//-                     - Edit bei ConcludedBySo zulassen (5 DisableButton()-
//-                  8.12.2015 - B. Fischer                                 -
//-                     - OperationsSo wird erst beim Propose mit dem       -
//-                         Login Namen gefuellt                            -
//-                     - FlagId aus Contract + nicht mehr aus Country      -
//-                 11.12.2015 - B. Fischer                                 -
//-                     - JS:ShowComplRemHistory() eingebunden              -
//-                 27.04.2017 - B. Fischer                                 -
//-                     - Buttons bei Tmp Access nicht anzeigen             -
//-                 12.07.2017 - B. Fischer                                 -
//-                     - $aAccess4 zugefuegt                               -
//-                 11.10.2017 - B. Fischer                                 -
//-                     - JS:ViewTermGuardconP1() eingebunden               -
//-                 23.11.2017 - B. Fischer                                 -
//-                     -  Button "NewGuardconContact" zugefuegt            -
//-                     - "GuardconBox3ID" zugefuegt                        -
//-                     - "GuardconBox3Typ" zugefuegt                       -
//-                     - JS:ChangeGuardconContact() eingebunden            -
//-                 29.11.2017 - B. Fischer                                 -
//-                     - $sIntRef zugefuegt                                -
//-                 24.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc zugefuegt                        -
//-                 29.01.2018 - B. Fischer                                 -
//-                     - $nOldList zugefuegt                               -
//-                  6.02.2018 - B. Fischer                                 -
//-                     - Box "Embarkation Time Update" bei Without PMSC raus-
//-                 20.03.2018 - B. Fischer                                 -
//-                     - JS:SetAllPmscCheck() eingebunden                  -
//-                 17.05.2019 - B. Fischer                                 -
//-                     - AddInvoice Button (Teilrechnung) zugefuegt        -
//-                 20.05.2019 - B. Fischer                                 -
//-                     - Partial Bill Nr in Button geschrieben             -
//-                 28.06. - 3.07.2019 - B. Fischer                         -
//-                     - Amended Files rausgenommen, nur fuer Westafrica   -
//-                             Add.Information erhalten                    -
//-                     - $nRegFilterId zugefuegt                           -
//-                     - WestAfrica ohne Box3 / Charterer                  -
//-                     - PMSC Auswahl Westafrika und nur wenn Term vorh.   -
//-                 24.07.2019 - B. Fischer                                 -
//-                     - Bugfix Anzeige reopen Button (Nur wenn kein FInv.)-
//-                 20.11.2019 - B. Fischer                                 -
//-                     - ViewTextTemplates() mit Westafrica + IndianOcean  -
//-                     - GetTextTemplateText(() mit Westafrica + Ind.Ocean -
//-                  5.03.2020 - B. Fischer                                 -
//-                     - Aufruf ContractPricingDetails() 2782 mit nList    -
//---------------------------------------------------------------------------

function ContractsOut($aBerechtigung, $nBerID, $nMenuID, $nCompanyID, $aAccess4, $sRoleID, $sOriginalFile, $aPostData, $sMode, $sMsg, $sStep, $nList, $sCoId, $nCDBID, $bBack, $bPricing, $bCancelContract, $nCancelFilter, $aUseContract, $nReederID, $nBack2Report, $nCtrWithoutPmsc, $bShowPmscToggle, $nTogglePmscNoPmsc, $nOldList, $nRegFilterId, $aTmpArg)
{
    $sDateFrom = null;
    $sDateTo = null;
    $bStart = null;
    $sDbOrder = null;
    $nCtrStatConcludeBySo = null;
    $nCtrStatConcludeByPmsc = null;
    $sDate120 = null;
    $sDate96 = null;
    $sDate72 = null;
    $sDate48 = null;
    $sDate24 = null;
    $nWestafrica = null;
    $nIndianOcean = null;
    $sPortOrigin = null;
    $sPortDestination = null;
    $nChartererID = null;
    $sCharterer = null;
    $nGuardconBox3ID = null;
    $sVesselName = null;
    $sVesselMail = null;
    $sVesselPhone = null;
    $sImo = null;
    $nUrgent = null;
    $sYearBuild = null;
    $sVesselType = null;
    $sVesselFlag = null;
    $sFlagCountry = null;
    $sOnMouseOver = null;
    $sFlagId = null;
    $sVesselLength = null;
    $sVesselWidth = null;
    $sVesselSpeed = null;
    $sPuIClub = null;
    $sBoardingPoint = null;
    $sBoardingEta = null;
    $sJsContrDate = null;
    $sBoardingTime = null;
    $sDropOffPoint = null;
    $sDropOffEta = null;
    $sDropOffTime = null;
    $sPmscDbId = null;
    $sUseCondition = null;
    $sPmscId = null;
    $nActFreeboard = null;
    $sActSpeed = null;
    $sNatCaptain = null;
    $sNatOfficers = null;
    $sNatCrew = null;
    $sBmp4YesNo = null;
    $sBmp4YesChecked = null;
    $sBmp4NoChecked = null;
    $sFaYesNo = null;
    $sFaChecked = null;
    $sFaNoChecked = null;
    $sActInformation = null;
    $nTmpContractId = null;
    $nPmscKey = null;
    $sTime96 = null;
    $sTime72 = null;
    $sTime48 = null;
    $sTime24 = null;
    $sTime120 = null;
    $aViaPorts = null;
    $sTermText = null;
    $nCtrStatWithdrawn = null;
    $nCtrStatDeclineBySo = null;
    $nCtrStatDeclideByPmsc = null;
    $nProposalNr = null;
    $nAnzPricingDetails = null;
    $nAnzOpenTerms = null;
    $aPricings = [];
    $sReButton = null;
    $aFInvExistEntry = [];
    $nInvTab = null;
    $sTabindex = null;
    $sContractText = null;
    $aPmscPortData = [];
    $nDefIdx        = 1;
    $nAnzTabs       = 8;
    $nTabIndex      = 0;
    $nGuardconBox3Typ = 0;
    $aContractData  = [];
    $bExport        = false;
    $sReadOnly      = true;
    $bMandatory     = false;

    if ($nList == NEW_VOYAGE)                                       // Neuer Kontrakt
    {
        $bMandatory = true;                                         // Pflichtfeld ON
        $sReadOnly = false;                                         // Schreibrecht ON
    }
    elseif ($nList == TMP_CONTRACTS)                                //  oder Tmp Kontrakt
    {
        $bMandatory = true;                                         // Pflichtfeld ON
        $sReadOnly = false;                                         // Schreibrecht ON
        $sMode = "edit";                                            // Edit Mode setzen
    }
    elseif ($sMode == "edit")
    {
        $bMandatory = true;                                         // Pflichtfeld ON

        if ($sRoleID == CLIENT_PMSC)                                // PMSC
            $sReadOnly = true;                                      // Schreibrecht OFF
    }

    //ProtocN("Contracts: nCtrWithoutPmsc", $nCtrWithoutPmsc, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PmscTab", "", 0, 12);

    if ($bMandatory == true)
        echo "<TR><TD colspan='". $nAnzTabs ."' class='MandantoryField ohne_rahmen'> * = mandatory fields </TD></TR>\n";

    HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

    HtmlMakeInputField("li", "hidden", "", $nList, true, "", "", "", 1);
    HtmlTrOpen();

    if ((($nList != NEW_VOYAGE) && ($nList != TMP_CONTRACTS)) ||    // Nicht Neu und nicht Tmp
        ($nList == CONTRACTED_VOYAGES) ||                           // Contracted
        ($nList == CONCLUDED_CONTRACTS))                            // Concluded
    {
        $aContractData = GetContractData($sRoleID, $nCompanyID, $aAccess4, $sCoId, $nCDBID, $sMode, $sStep, $nList);
        //DebugArray($aContractData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);

        $nCDBID                 = $aContractData[$nDefIdx]['ID'];
        $nCtrStatWithdrawn      = ($aContractData[$nDefIdx]['Withdrawn'] != "")         ? true  : false;
        $nCtrStatDeclineBySo    = ($aContractData[$nDefIdx]['DeclinedBySo'] != "")      ? true  : false;
        $nCtrStatDeclideByPmsc  = ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")    ? true  : false;
        $nCtrStatConcludeByPmsc = ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")   ? true  : false;
        $nCtrStatConcludeBySo   = ($aContractData[$nDefIdx]['ConcludedBySo'] != "")     ? true  : false;


//---
//- Contract ID / User Info  / With | Without PMSC
//---
        $nGesperrt = (($sMode == "edit") || ($bBack == false) || ($nBack2Report == 1)) ? true : false;
        $nTabIndex++;
        HtmlMakeLabel("Contract ID:", "ohne_rahmen text_norm");     // Contract ID
        HtmlMakeInputField("CoId", "text", "width_180px", $aContractData[$nDefIdx]['ContractID'], $nGesperrt, "", "", "onchange=\"document.data.action='". $sOriginalFile ."?B=". $nMenuID ."';submit();\"", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

        HtmlMakeLabel("Created by: ".$aContractData[$nDefIdx]['CompanyName'], "ohne_rahmen text_bold", "", 2);
        $sUserInfo = "Name: ".$aContractData[$nDefIdx]['UserName']."\n"."eMail: ".$aContractData[$nDefIdx]['UserMail']."\n"."Phone: ".$aContractData[$nDefIdx]['UserPhone'];
        HtmlMakeLabel("from User: ".$aContractData[$nDefIdx]['UserName'], "ohne_rahmen text_bold", "", 2, 0, "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sUserInfo)) ."');\" onmouseout='UnTip();'");
        HtmlMakeLabel("at: ".$aContractData[$nDefIdx]['DateCreate'], "ohne_rahmen text_bold");
    }
    elseif ($nList == TMP_CONTRACTS)                                // Temp Kontrakt
    {
        $nTmpContractId = $sCoId;
        $aContractData  = GetTmpContracts($sRoleID, $nCompanyID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder, $sCoId);
        //DebugArray($aContractData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ."- aContractData");

        //ProtocN("Contracts: nCompanyID", $nCompanyID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        //ProtocN("Contracts: nReederID", $nReederID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        //ProtocN("Contracts: _SESSION['compid']", $_SESSION['compid'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($sCoId > 0)
            $nCompanyID = $aContractData[$nDefIdx]['CompanyID'];
        else
            $nCompanyID     = (($sRoleID == CLIENT_MRQ) && ($nCompanyID == "")) ? $nReederID : "";      // Wenn MRQ, Company ID setzen

        $nReederID == "" ? $nReederID = $nCompanyID : "";

        if ($sRoleID == CLIENT_MRQ)                                 // Wenn MRQ
            $_SESSION['compid'] = $nCompanyID;                      // Company ID in Session setzen

        //ProtocN("Contracts: nCompanyID", $nCompanyID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        HtmlMakeLabel("Contract ID:", "ohne_rahmen width_180px text_norm");     // Contract ID
        HtmlMakeInputField("CoId", "text", "width_180px", $aContractData[$nDefIdx]['ContractID'], true, "", "", "", 3, "class='ohne_rahmen'");
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                 // Leeres Tab

        HtmlTrClose();                                              // TR Schliessen

        HtmlTrOpen();                                               // TR Offnen

        if (($sMode == "save") && ($sMsg != ""))                    // Fehler beim Speichern
            $sIntRef = SecureInput($aPostData['IntRefNo']);         // Daten wieder anzeigen
        else                                                        // Bestehender Satz
            $sIntRef = $aContractData[$nDefIdx]['IntRefNo'];        // Daten ausgeben

        HtmlMakeLabel("Internal Reference No.:", "ohne_rahmen text_norm");      // Int Ref No
        HtmlMakeInputField("IntRefNo", "text", "width_180px", $sIntRef, false, "", "", "", 3, "class='ohne_rahmen'");
        $sOperationsSo = $aContractData[$nDefIdx]['OperationsSo'];
        HtmlMakeLabel("Operations:", "ohne_rahmen text_norm");      // Operations Shipmanager
        HtmlMakeInputField("OperationsSo", "text", "width_250px", $sOperationsSo, true, "", "", "", 2, "class='ohne_rahmen'");

        HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");                 // Leeres Tab
    }
    else                                                            // Neue Kontrakte
    {
        if ($sRoleID == CLIENT_MRQ)
        {
            if ($nReederID == "")
                $sReadOnly = true;                                  // Schreibrecht AUS

            if ($nReederID == "")
                SelectReeder($nMenuID, $nReederID, $nList, $nCancelFilter, $nCtrWithoutPmsc, $nRegFilterId, true);      // Reeder auswaehlen
            else
            {
                HtmlMakeLabel("Selected shipmanager:", "ohne_rahmen width_180px text_norm");        // Contract ID
                HtmlMakeInputField("SelectedSm", "text", "width_360px", GetCompanyNameById($nReederID), true, "", "", "", 3, "class='ohne_rahmen'");
                HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");         // Leeres Tab
            }

            $nCompanyID = $nReederID;                               // Company ID merken
            $_SESSION['compid'] = $nCompanyID;                      // und in Session setzen
            HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");             // Leeres Tab
            HtmlTrClose();                                          // TR Schliessen
            HtmlTrOpen();                                           // TR Offnen

        }

        HtmlMakeLabel("Contract ID:", "ohne_rahmen width_180px text_norm");     // Contract ID
        HtmlMakeInputField("CoId", "text", "width_180px", $aContractData[$nDefIdx]['ContractID'], true, "", "", "", 3, "class='ohne_rahmen'");
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                 // Leeres Tab
        HtmlTrClose();                                              // TR Schliessen

        HtmlTrOpen();                                               // TR Offnen

        if (($sMode == "save") && ($sMsg != ""))                    // Fehler beim Speichern
            $sIntRef = SecureInput($aPostData['IntRefNo']);         // Daten wieder anzeigen
        else                                                        // Bestehender Satz
            $sIntRef = $aContractData[$nDefIdx]['IntRefNo'];        // Daten ausgeben

        HtmlMakeLabel("Internal Reference No.:", "ohne_rahmen text_norm");      // Int Ref No
        HtmlMakeInputField("IntRefNo", "text", "width_180px", $sIntRef, false, "", "", "", 3, "class='ohne_rahmen'");

//      HtmlMakeInputField(CtrWithoutPmsc, "hidden", "", $nCtrWithoutPmsc, true, "", "", "", 1);
        HtmlMakeInputField("OperationsSo", "hidden", "", "", true, "", "", "", 1);

        $nCtrWithoutPmsc = $nTogglePmscNoPmsc < 0 ? 0 : $nCtrWithoutPmsc;       // Default = With PMSC

        if ($bShowPmscToggle == true)
        {
            $sChk       = $nCtrWithoutPmsc == 1 ? "checked" : '';               // Check setzen
            $sTgTxt     = $sChk != '' ? "(Without PMSC)" : "(With PMSC)";       // Text setzen
            $sToggleJs  = "onchange=\"javascript:TogglePmscNoPmsc(this, '". $sOriginalFile ."', '". $nMenuID ."', '". $nList ."', '". $nCompanyID ."');\""; // Toggle JS

            HtmlMakeInputField("NoPmscSwith", "checkbox", "", $nCtrWithoutPmsc, false, "", $sChk, $sToggleJs, 1, "class='ohne_rahmen text_toggle'", "", false, 0, false, false, "Toggle NO PMSC / PMSC:");  // No Pmsc + Abrechnung Schalter
            HtmlMakeLabel("<div id='PmscNoPmscInfo'> ". $sTgTxt ." </div>", "or text_toggle", "", 1);   // Feld Label
        }
        else
            HtmlLeerTd(2, "ohne_rahmen");                           // Leeres Tab

        HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");                 // Leeres Tab
    }

    HtmlMakeInputField('CtrWithoutPmsc', "hidden", "", $nCtrWithoutPmsc, true, "", "", "", 1);
    HtmlTrClose();                                                  // TR Schliessen


//---
//- Internal Reference No
//---
    if (($nList != NEW_VOYAGE) &&                                   // Nicht Neu
        ($nList != TMP_CONTRACTS))                                  //  und nicht Tmp
    {
        $bIntRefNoReadOnly = (($nList == PROPOSED_CONTRACTS) && ($sMode == "edit") && ($sRoleID != CLIENT_PMSC)) ? false : true;
        HtmlTrOpen();                                               // TR Offnen
        HtmlMakeLabel("Internal Reference No.:", "ohne_rahmen text_norm");      // Int Ref No
        if (($sMode == "save") && ($sMsg != ""))                    // Fehler beim Speichern
            $sIntRef = SecureInput($aPostData['IntRefNo']);         // Daten wieder anzeigen
        else                                                        // Bestehender Satz
            $sIntRef = $aContractData[$nDefIdx]['IntRefNo'];        // Daten ausgeben
        HtmlMakeInputField("IntRefNo", "text", "width_180px", $sIntRef, $bIntRefNoReadOnly, "", "", "", 2, "class='ohne_rahmen'");
        HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");                 // Leeres Tab
        HtmlTrClose();                                              // TR Schliessen
    }


//---
//- Proposed
//---
    if ($aContractData[$nDefIdx]['Proposed'] != "")
    {
        HtmlTrOpen();
        HtmlMakeLabel("Proposed:", "ohne_rahmen text_norm");        // Contract ID
        HtmlMakeInputField("Proposed", "text", "width_80px", $aContractData[$nDefIdx]['Proposed'], true, "", "", "", 1, "class='ohne_rahmen'");
        HtmlMakeLabel("by:", "ohne_rahmen text_norm");              // Contract ID
        HtmlMakeInputField("ProposedComp", "text", "width_130px", GetCompanyNameById($aContractData[$nDefIdx]['CompanyID']), true, "", "", "", 1, "class='ohne_rahmen'");

        if ($aContractData[$nDefIdx]['CtrWithoutPmsc'] == 0)        // Contract Mit PMSC + Abrechnung
        {
            HtmlMakeLabel("PMSC:", "ohne_rahmen text_norm", "", 1);
            HtmlMakeInputField("ToPmsc", "text", "width_250px", GetPmscNameById($aContractData[$nDefIdx]['fk_pmsc']), true, "", "", "", 2, "class='ohne_rahmen'");
            HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");             // Leeres Tab
        }
        else                                                        // Contract Ohne PMSC + Abrechnung
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                 // Leeres Tab

        HtmlTrClose();                                              // TR Schliessen

        HtmlTrOpen();                                               // TR Offnen
        $bReadWriteSo = $bReadWritePmsc = $sReadOnly;

        if (($sRoleID == CLIENT_BROKER) ||                          // und Broker
            ($sRoleID == CLIENT_REEDER) &&                          // oder Reeder
            ($sMode == "edit") &&                                   // Edit Mode
            ($nCtrStatConcludeBySo == false))                       // aber nur wenn noch nicht concluded
            $bReadWriteSo = false;

        $sOperationsSo = trim($aContractData[$nDefIdx]['OperationsSo']) == "" ? GetOperationsByClientId($aContractData[$nDefIdx]['CompanyID']) : $aContractData[$nDefIdx]['OperationsSo'];
        HtmlMakeLabel("Operations:", "ohne_rahmen text_norm");      // Operations Shipmanager
        HtmlMakeInputField("OperationsSo", "text", "width_250px", $sOperationsSo, true, "", "", "", 3, "class='ohne_rahmen'");

        if (($sRoleID == CLIENT_PMSC) &&                            // Pmsc
            ($sMode == "edit") &&                                   // Edit Mode
            ($nCtrStatConcludeByPmsc == false))                     // aber nur wenn noch nicht concluded
            $bReadWritePmsc = false;

        if ($aContractData[$nDefIdx]['CtrWithoutPmsc'] == 0)        // Contract Mit PMSC + Abrechnung
        {
            $sOperationsPmsc = trim($aContractData[$nDefIdx]['OperationsPmsc']) == "" ? GetOperationsByClientId($aContractData[$nDefIdx]['fk_pmsc']) : $aContractData[$nDefIdx]['OperationsPmsc'];
            HtmlMakeLabel("Operations PMSC:", "ohne_rahmen text_norm"); // Operations Pmsc
            HtmlMakeInputField("OperationsPmsc", "text", "width_250px", $sOperationsPmsc, true, "", "", "", 2, "class='ohne_rahmen'");
            HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");             // Leeres Tab
        }
        else                                                        // Contract ohne PMSC + Abrechnung
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");             // Leeres Tab

        HtmlTrClose();                                              // TR Schliessen
    }

    HtmlMakeInputField("cDbId",     "hidden", "", $aContractData[$nDefIdx]['ID'], true, "", "", "", 1);
    HtmlMakeInputField("CompanyID", "hidden", "", $nCompanyID, true, "", "", "", 1);
    HtmlMakeInputField("RoleID",    "hidden", "", $sRoleID, true, "", "", "", 1);
    HtmlMakeInputField("OperationsSoId", "hidden", "", $aContractData[$nDefIdx]['OperationsSoId'], true, "", "", "", 1);


//---
//- Contract Withdrawn / Kennzeichnen
//---
    if (($aContractData[$nDefIdx]['Withdrawn'] != "") &&
        (($sRoleID == CLIENT_BROKER) ||                             // oder Broker
         ($sRoleID == CLIENT_REEDER) ||                             // oder Reeder
         ($sRoleID == CLIENT_PMSC)))                                // Pmsc
    {
        //protoc("aContractData[$nDefIdx]['Withdrawn']", $aContractData[$nDefIdx]['Withdrawn']);
        echo "<script type='text/javascript'> ShowTitleAdd(' - Withdrawn at ". $aContractData[$nDefIdx]['Withdrawn'] ."', 'TitleAdd'); </script>";

        if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
            (($sCoId != "") && ($nList != NEW_VOYAGE)) &&
            ($nBack2Report == 0))
        {
            //ProtocN("Contracts: 2- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
        }
    }


//---
//- Contract Declined / Edit sperren
//---
    if ((($aContractData[$nDefIdx]['DeclinedBySo'] != "") ||
         ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")) &&
        (($sRoleID == CLIENT_BROKER) ||                             // oder Broker
         ($sRoleID == CLIENT_REEDER) ||                             // oder Reeder
         ($sRoleID == CLIENT_PMSC)))                               // Pmsc
    {
        //protoc("aContractData[$nDefIdx]['DeclinedBySo']", $aContractData[$nDefIdx]['DeclinedBySo']);
        echo "<script type='text/javascript'> ShowTitleAdd(' - Declined ', 'TitleAdd'); </script>";

        if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
            (($sCoId != "") && ($nList != NEW_VOYAGE)) &&
            ($nBack2Report == 0))
        {
            //ProtocN("Contracts: 3- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
        }
    }


//---
//- Contract Concluded / Edit sperren
//---
    if (($aContractData[$nDefIdx]['ConcludedByPmsc'] != "") &&      // Concluded by PMSC
        ($sRoleID == CLIENT_PMSC))                                  // Pmsc
    {
        if ($nOldList != WITHOUT_PMSC_CONTRACTS)
            echo "<script type='text/javascript'> ShowTitleAdd(' - Concluded at ". $aContractData[$nDefIdx]['ConcludedByPmsc'] ."', 'TitleAdd'); </script>";
        //protoc("aContractData[$nDefIdx]['ConcludedByPmsc']", $aContractData[$nDefIdx]['ConcludedByPmsc']);

        if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
            (($sCoId != "") && ($nList != NEW_VOYAGE)) &&
            ($nBack2Report == 0))
        {
            //ProtocN("Contracts: 4- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
        }
    }

    if (($aContractData[$nDefIdx]['ConcludedBySo'] != "") &&
         (($sRoleID == CLIENT_BROKER) ||                            // oder Broker
         ($sRoleID == CLIENT_REEDER)))                              // oder Reeder
    {
        if ($nOldList != WITHOUT_PMSC_CONTRACTS)
            echo "<script type='text/javascript'> ShowTitleAdd(' - Concluded at ". $aContractData[$nDefIdx]['ConcludedBySo'] ."', 'TitleAdd'); </script>";
        //protoc("aContractData[$nDefIdx]['ConcludedBySo']", $aContractData[$nDefIdx]['ConcludedBySo']);
    }


//---
//- Daten zuweisen. Aus Postdata oder DB
//---
    if ((($sMode == "save") && ($sMsg != "")) || (isset($_GET['tp'])))  // Save oder Fehler
    {
        $sPortOrigin        = SecureInput($aPostData['PortOrigin']);
        $sPortDestination   = SecureInput($aPostData['PortDestination']);
        $sCharterer         = SecureInput($aPostData['Charterer']);
        $nChartererID       = SecureInput($aPostData['ChartererID']);
        $nGuardconBox3ID    = SecureInput($aPostData['GuardconBox3ID']);
        $nGuardconBox3Typ   = SecureInput($aPostData['GuardconBox3Typ']);
        $sVesselName        = SecureInput($aPostData['VesselInContract']);
        $sImo               = SecureInput($aPostData['IMO']);
        $sYearBuild         = SecureInput($aPostData['YearBuild']);
        $sVesselType        = SecureInput($aPostData['VesselType']);
        $sVesselLength      = SecureInput($aPostData['VesselLength']);
        $sVesselWidth       = SecureInput($aPostData['VesselWidth']);
        $sFlagCountry       = SecureInput($aPostData['VesselFlag']);
        $sFlagId            = SecureInput($aPostData['FlagId']);
        $sVesselSpeed       = SecureInput($aPostData['VesselSpeed']);
        $sPuIClub           = SecureInput($aPostData['PuIClub']);
        $sPuIFrom           = SecureInput($aPostData['PuIFrom']);
        $sPuIUntil          = SecureInput($aPostData['PuIUntil']);
        $nActFreeboard      = SecureInput($aPostData['ActFreeboard']);
        $sActSpeed          = SecureInput($aPostData['ActSpeed']);
        $sNatCaptain        = SecureInput($aPostData['NatCaptain']);
        $sNatOfficers       = SecureInput($aPostData['NatOfficers']);
        $sNatCrew           = SecureInput($aPostData['NatCrew']);
        $sBmp4YesNo         = SecureInput($aPostData['Bmp4YesNo']);
        $sFaYesNo           = SecureInput($aPostData['FaYesNo']);
        $sActInformation    = SecureInput($aPostData['ActInformation']);
        $sContractText      = SecureInput($aPostData['contract_notice']);
        $sDate120           = SecureInput($aPostData['Date120']);
        $sTime120           = SecureInput($aPostData['Time120']);
        $sDate96            = SecureInput($aPostData['Date96']);
        $sTime96            = SecureInput($aPostData['Time96']);
        $sDate72            = SecureInput($aPostData['Date72']);
        $sTime72            = SecureInput($aPostData['Time72']);
        $sDate48            = SecureInput($aPostData['Date48']);
        $sTime48            = SecureInput($aPostData['Time48']);
        $sDate24            = SecureInput($aPostData['Date24']);
        $sTime24            = SecureInput($aPostData['Time24']);
        $sUseCondition      = SecureInput($aPostData['UseCondition']);

        $nWestafrica        = SecureInput($aPostData['Westafrica']);
        $nIndianOcean       = SecureInput($aPostData['IndianOcean']);

        if (!isset($_GET['tp']))
            $nCtrWithoutPmsc    = SecureInput($aPostData['CtrWithoutPmsc']);

        isset($aPostData['Urgent']) ? $nUrgent = 1 : $nUrgent = 0;
    }
    elseif ($nList == TMP_CONTRACTS)                                // Temp Contract
    {
        $sPortOrigin        = $aContractData[$nDefIdx]['PortOrigin'] != "" ? $aContractData[$nDefIdx]['PortOrigin'] : "";
        $sPortDestination   = $aContractData[$nDefIdx]['PortDestination'] != "" ? $aContractData[$nDefIdx]['PortDestination'] : "";
        $sCharterer         = $aContractData[$nDefIdx]['Charterer'];
        $nChartererID       = $aContractData[$nDefIdx]['ChartererID'];
        $nGuardconBox3ID    = $aContractData[$nDefIdx]['GuardconBox3ID'];
        $nGuardconBox3Typ   = $aContractData[$nDefIdx]['GuardconBox3Typ'];
        $sVesselName        = $aContractData[$nDefIdx]['VesselName'];
        $sImo               = $aContractData[$nDefIdx]['IMO'];
        $sYearBuild         = $aContractData[$nDefIdx]['YearBuild'];
        $sVesselType        = $aContractData[$nDefIdx]['VesselType'];
        $sVesselLength      = $aContractData[$nDefIdx]['VesselLength'];
        $sVesselWidth       = $aContractData[$nDefIdx]['VesselWidth'];
        $sVesselFlag        = $aContractData[$nDefIdx]['Flagge'];
        $sVesselMail        = $aContractData[$nDefIdx]['VesselMail'];
        $sVesselPhone       = $aContractData[$nDefIdx]['VesselPhone'];
        $sFlagCountry       = $aContractData[$nDefIdx]['FlagCountry'];
        $sFlagId            = $aContractData[$nDefIdx]['FlagID'];
        $sVesselSpeed       = $aContractData[$nDefIdx]['VesselSpeed'];
        $sPuIClub           = $aContractData[$nDefIdx]['PuIClub'];

        $sBoardingPoint     = $aContractData[$nDefIdx]['BoardingPoint'];
        $sBoardingEta       = $aContractData[$nDefIdx]['BoardingEta'];
        $sBoardingTime      = $aContractData[$nDefIdx]['BoardingTime'];
        $sDropOffPoint      = $aContractData[$nDefIdx]['DropOffPoint'];
        $sDropOffEta        = $aContractData[$nDefIdx]['DropOffEta'];
        $sDropOffTime       = $aContractData[$nDefIdx]['DropOffTime'];
        $sTotalTime         = $aContractData[$nDefIdx]['TotalTime'];

        $nActFreeboard      = $aContractData[$nDefIdx]['ActFreeboard'];
        $sActSpeed          = $aContractData[$nDefIdx]['ActSpeed'];
        $sNatCaptain        = $aContractData[$nDefIdx]['NatCaptain'];
        $sNatOfficers       = $aContractData[$nDefIdx]['NatOfficers'];
        $sNatCrew           = $aContractData[$nDefIdx]['NatCrew'];
        $sBmp4YesNo         = strval($aContractData[$nDefIdx]['Bmp4YesNo']);
        $sFaYesNo           = strval($aContractData[$nDefIdx]['FaYesNo']);
        $sActInformation    = ltrim($aContractData[$nDefIdx]['ActInformation']);
        $sUseCondition      = $aContractData[$nDefIdx]['UseCondition'];
        $nUrgent            = $aContractData[$nDefIdx]['Urgent'];
        $nCtrWithoutPmsc    = $aContractData[$nDefIdx]['CtrWithoutPmsc'];
        $nWestafrica        = $aContractData[$nDefIdx]['Westafrica'];
        $nIndianOcean       = $aContractData[$nDefIdx]['IndianOcean'];

        $sDate120 = "";
        $sTime120 = "";
        $sDate96 = "";
        $sTime96 = "";
        $sDate72 = "";
        $sTime72 = "";
        $sDate48 = "";
        $sTime48 = "";
        $sDate24 = "";
        $sTime24 = "";
    }
    else                                                            // Daten aus DB
    {
        if ((is_countable($aContractData) ? count($aContractData) : 0) > 0)
        {
            $sPortOrigin        = $aContractData[$nDefIdx]['PortOrigin'] != "" ? $aContractData[$nDefIdx]['PortOrigin'] : "";
            $sPortDestination   = $aContractData[$nDefIdx]['PortDestination'] != "" ? $aContractData[$nDefIdx]['PortDestination'] : "";
            $sCharterer         = $aContractData[$nDefIdx]['Charterer'];
            $nChartererID       = $aContractData[$nDefIdx]['ChartererID'];
            $nGuardconBox3ID    = $aContractData[$nDefIdx]['GuardconBox3ID'];
            $nGuardconBox3Typ   = $aContractData[$nDefIdx]['GuardconBox3Typ'];
            $sVesselName        = $aContractData[$nDefIdx]['VesselName'];
            $sFlagId            = $aContractData[$nDefIdx]['FlagID'];
            $sImo               = $aContractData[$nDefIdx]['IMO'];
            $sYearBuild         = $aContractData[$nDefIdx]['YearOfBuild'];
            $sVesselType        = $aContractData[$nDefIdx]['VesselType'];
            $sVesselLength      = $aContractData[$nDefIdx]['VesselLength'];
            $sVesselWidth       = $aContractData[$nDefIdx]['VesselWidth'];
            $sVesselFlag        = $aContractData[$nDefIdx]['Flagge'];
            $sVesselMail        = $aContractData[$nDefIdx]['VesselMail'];
            $sVesselPhone       = $aContractData[$nDefIdx]['VesselPhone'];
            $sFlagCountry       = $aContractData[$nDefIdx]['FlagCountry'];
            $sVesselSpeed       = $aContractData[$nDefIdx]['VesselSpeed'];
            $sPuIClub           = $aContractData[$nDefIdx]['PuIClub'];
            $sPuIFrom           = $aContractData[$nDefIdx]['PuIFrom'];
            $sPuIUntil          = $aContractData[$nDefIdx]['PuIUntil'];
            $nActFreeboard      = $aContractData[$nDefIdx]['ActFreeboard'];
            $sActSpeed          = $aContractData[$nDefIdx]['ActSpeed'];
            $sNatCaptain        = $aContractData[$nDefIdx]['NatCaptain'];
            $sNatOfficers       = $aContractData[$nDefIdx]['NatOfficers'];
            $sNatCrew           = $aContractData[$nDefIdx]['NatCrew'];
            $sBmp4YesNo         = strval($aContractData[$nDefIdx]['Bmp4YesNo']);
            $sFaYesNo           = strval($aContractData[$nDefIdx]['FaYesNo']);
            $sActInformation    = ltrim($aContractData[$nDefIdx]['ActInformation']);
            $sDate120           = $aContractData[$nDefIdx]['Date120'];
            $sTime120           = $aContractData[$nDefIdx]['Time120'];
            $sDate96            = $aContractData[$nDefIdx]['Date96'];
            $sTime96            = $aContractData[$nDefIdx]['Time96'];
            $sDate72            = $aContractData[$nDefIdx]['Date72'];
            $sTime72            = $aContractData[$nDefIdx]['Time72'];
            $sDate48            = $aContractData[$nDefIdx]['Date48'];
            $sTime48            = $aContractData[$nDefIdx]['Time48'];
            $sDate24            = $aContractData[$nDefIdx]['Date24'];
            $sTime24            = $aContractData[$nDefIdx]['Time24'];
            $sUseCondition      = $aContractData[$nDefIdx]['UseCondition'];
            $nUrgent            = $aContractData[$nDefIdx]['Urgent'];
            $nCtrWithoutPmsc    = $aContractData[$nDefIdx]['CtrWithoutPmsc'];
            $nWestafrica        = $aContractData[$nDefIdx]['Westafrica'];
            $nIndianOcean       = $aContractData[$nDefIdx]['IndianOcean'];
        }

        if ($sDate120 == '01.01.1900')
        {
            $sDate120 = "";
            $sTime120 = "";
        }

        if ($sDate96 == '01.01.1900')
        {
            $sDate96 = "";
            $sTime96 = "";
        }

        if ($sDate72 == '01.01.1900')
        {
            $sDate72 = "";
            $sTime72 = "";
        }

        if ($sDate48 == '01.01.1900')
        {
            $sDate48 = "";
            $sTime48 = "";
        }

        if ($sDate24 == '01.01.1900')
        {
            $sDate24 = "";
            $sTime24 = "";
        }

        $nGuardconBox3Typ = $nGuardconBox3Typ == "" ? 0 : $nGuardconBox3Typ;
        //ProtocN("Contracts: 3 nCtrWithoutPmsc", $nCtrWithoutPmsc, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }

    //ProtocN("Contracts: nWestafrica", $nRegFilterId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //ProtocN("Contracts: nIndianOcean", $nIndianOcean, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $nWaIoRegion = $nWestafrica == 1 ? WESTAFRICA : ($nIndianOcean == 1 ? INDIANOCEAN : 0);

    if ($nList == NEW_VOYAGE)                                       // Neuer Contract
    {
        $sBmp4YesNo = 1;
        $sFaYesNo = 1;
        $nWaIoRegion = $nRegFilterId;

        switch ($nWaIoRegion)
        {
            case WESTAFRICA:
                $nWestafrica = 1;
                break;
            case INDIANOCEAN:
                $nIndianOcean = 1;
                break;
        } // switch
    }
    // ProtocN("Contracts: nCtrWithoutPmsc", $nCtrWithoutPmsc, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    // ProtocN("Contracts: nRegFilterId", $nRegFilterId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    // ProtocN("Contracts: nWaIoRegion", $nWaIoRegion, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Voyage from - to
//---
    HtmlTrOpen();
    HtmlMakeInputField("Westafrica",  "hidden", "", $nWestafrica);      // Westafrica
    HtmlMakeInputField("IndianOcean",  "hidden", "", $nIndianOcean);    // IndianOcean

    $nTabIndex++;
    HtmlMakeLabel("Port Origin:", "ohne_rahmen text_norm");         // Port Origin
    HtmlMakeInputField("PortOrigin", "text", "width_130px", $sPortOrigin, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

    $nTabIndex++;
    HtmlMakeLabel("Port Destination:", "ohne_rahmen text_norm");    // Port Destination
    HtmlMakeInputField("PortDestination", "text", "width_130px", $sPortDestination, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

    if ($nCtrWithoutPmsc == 0)                                      // Contract mit PMSC + Abrechnung
    {
        if ($nWaIoRegion != WESTAFRICA)                             // West Afrika ohne Charter + Box3
        {
            $nTabIndex++;                                               // Tab Index erhoehen
            HtmlMakeLabel("Guardcon Address Box 3:", "ohne_rahmen text_norm");  // Charterer

            if ($sReadOnly == true)                                 // Nur lesen
            {
                //  ProtocN("Contracts: sCharterer", $sCharterer, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //  ProtocN("Contracts: nChartererID", $nChartererID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //  ProtocN("Contracts: Read nGuardconBox3Typ", $nGuardconBox3Typ, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //  ProtocN("Contracts: Read nGuardconBox3ID", $nGuardconBox3ID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if (($nGuardconBox3Typ == 0) &&
                    ($nChartererID == 0))
                    HtmlMakeInputField("Charterer", "text", "width_250px", $sCharterer, $sReadOnly, "", "", "", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
                else
                    HtmlMakeInputField("Charterer", "text", "width_250px", GetChartererNameById($nChartererID, $nGuardconBox3Typ, $nGuardconBox3ID), $sReadOnly, "", "", "", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

                HtmlMakeInputField("ChartererID", "hidden", "", $nChartererID); // Charterer ID
                HtmlLeerTd(1, "ohne_rahmen");
            }
            else                                                    // Schreiben
            {
                if (($nList == NEW_VOYAGE) ||                       // Neuer Contract
                    ($nList == TMP_CONTRACTS))                      // Tmp Contract
                    SelectCharterer($nMenuID, $nReederID, $nChartererID, $nGuardconBox3ID, $nGuardconBox3Typ);  // DropdownBox fuer Charterer

                //  ProtocN("Contracts: nChartererID", $nChartererID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //  ProtocN("Contracts: Write GuardconBox3ID", $nGuardconBox3ID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //  ProtocN("Contracts: Write GuardconBox3Typ", $nGuardconBox3Typ, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }
            HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen");             // Leere Tabs
        }
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                 // Leere Tabs
    }                                                               // Contract ohne PMSC + Abrechnung
    else
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                 // Leere Tabs

    HtmlMakeInputField("GuardconBox3ID",  "hidden", "", $nGuardconBox3ID);  // GuardconBox3ID
    HtmlMakeInputField("GuardconBox3Typ", "hidden", "", $nGuardconBox3Typ); // GuardconBox3Typ
    HtmlTrClose();                                                  // TR schliessen


//---
//- My Vessel / Ship
//---
    HtmlTrOpen();
    $nTabIndex++;
    HtmlMakeLabel("My Ship:", "ohne_rahmen text_norm", "", 1, $bMandatory);     // Label Vessel
    MakeAutoVesselSelect(0, 'VesselInContract', $sVesselName, $sReadOnly, $nTabIndex);      // Vessel selektieren (autosuggest)

    $nTabIndex++;
    HtmlMakeLabel("IMO:", "ohne_rahmen text_norm", "", 1, $bMandatory);         // IMO
    if ($sReadOnly == true)                                                     // Schreibgeschuetzt ?
    {
        $sText = "Vessel Mail: ". $sVesselMail ." <br>Vessel Sat Phone: ". $sVesselPhone ."<br>";
        $sText = ConvertStr2JsStr($sText);
        $sOnMouseOver = "onmouseover=\"Tip(' ". $sText ." ');\" onmouseout='UnTip();'";
        HtmlMakeInputField("IMO", "text", "width_70px", $sImo, $sReadOnly, "", "maxlength=7", $sOnMouseOver, 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
    }
    else                                                            // Edit Mode
    {
        HtmlMakeInputField("IMO", "text", "width_70px", $sImo, $sReadOnly, "", "maxlength=7", "onchange=\"javascript:ajax_call_back('vessel', this.value);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
    }

    if ($nCtrWithoutPmsc == 0)                                      // Mit PMSC + Abrechnung
    {
        HtmlMakeLabel("Mark as URGENT:", "ohne_rahmen text_bold_rot", "");  // Dringlichkeitsflag

        if ($sReadOnly == false)
        {
            $sUrgentChk = $nUrgent == 1 ? "checked" : "";
            HtmlMakeInputField("Urgent", "checkbox", "", "", $sReadOnly, "", $sUrgentChk, "", 1, "class='ohne_rahmen'");
        }
        else
        {
            $sUrgent = $nUrgent == 1 ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
            HtmlMakeLabel($sUrgent, "ohne_rahmen text_norm", "");               // Dringlichkeitsflag
        }

        HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");                 // Leere Tabs
    }
    else                                                            // Ohne PMSC + Abrechnung
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");

    HtmlTrClose();                                                  // TR schliessen


    if ($bCancelContract == false)                                  // Anzeigen, wenn nicht im Modus Cancel
    {
//---
//- Vessel Data Zeile 1  (Build, Type, Flag
//---
        HtmlTrOpen();
        HtmlMakeLabel("Ship build:", "ohne_rahmen text_norm contract_info_bg"); // Label Year of Building
        HtmlMakeInputField("YearBuild", "text", "width_40px contract_info_bg", $sYearBuild, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

        HtmlMakeLabel("Ship type:", "ohne_rahmen text_norm contract_info_bg");  // Label Vessel Type
        HtmlMakeInputField("VesselType", "text", "width_100px contract_info_bg", $sVesselType, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

        HtmlMakeLabel("Flag State:", "ohne_rahmen text_norm contract_info_bg"); //  "", 1, false, "rowspan='2'");

        if ($nList == NEW_VOYAGE)
            $sFlagge = "";
        else
            $sFlagge = "<img src='images/flags/tiny/". $sVesselFlag ."' title='". $sFlagCountry ."' alt='". $sFlagCountry ."' border='0'>";
// ProtocN("Contracts: sVesselFlag", $sVesselFlag, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sFlagCountry", $sFlagCountry, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: FlagId", $sFlagId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        echo "<TD class='ohne_rahmen text_norm contract_info_bg' $sOnMouseOver>\n";
        echo "<INPUT readonly='readonly' class='background_inactive contract_info_bg' style='text-align:center;' name='VesselFlag' id='VesselFlag' type='text' title='". $sFlagCountry ."' value='". $sFlagCountry ."'>\n";
        echo "</TD>\n";
        if ($sFlagge != "")
            HtmlMakeLabel($sFlagge, "ohne_rahmen text_norm contract_info_bg", "text-align:center;", 2, false, $sOnMouseOver);
        else
            HtmlLeerTd(2, "ohne_rahmen contract_info_bg");

        if ($nList == TMP_CONTRACTS)
            $nFId = $sFlagId;
        else
            $nFId = SecureInput($aPostData['FlagId']) != "" ? SecureInput($aPostData['FlagId']) : "0";
        HtmlMakeInputField("FlagId", "hidden", "", $sFlagId);       // Flag ID

        HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen");
        HtmlTrClose();


//---
//- Vessel Data Zeile 2 (Length, witdh, Speed)
//---
        HtmlTrOpen();
        HtmlMakeLabel("Ship length:", "ohne_rahmen text_norm contract_info_bg");    // Label Vessel Laenge
        HtmlMakeInputField("VesselLength", "text", "width_40px  contract_info_bg", $sVesselLength, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

        HtmlMakeLabel("Ship width:", "ohne_rahmen text_norm contract_info_bg");     // Label Vessel Breite
        HtmlMakeInputField("VesselWidth", "text", "width_40px  contract_info_bg", $sVesselWidth, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

        HtmlMakeLabel("Vessel speed:", "ohne_rahmen text_norm contract_info_bg");   // Label Vessel Speed
        HtmlMakeInputField("VesselSpeed", "text", "width_40px  contract_info_bg", $sVesselSpeed, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

        HtmlMakeLabel("P&I Club:", "ohne_rahmen text_norm contract_info_bg");       // Label P&I Club
        HtmlMakeInputField("PuIClub", "text", "contract_info_bg", $sPuIClub, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

        HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen");
        HtmlTrClose();


//---
//- Vessel Data Zeile 3 (P&I Club Daten)
//---
//      HtmlTrOpen();
//      HtmlMakeLabel("P&I Club:", "ohne_rahmen text_norm contract_info_bg");       // Label P&I Club
//      HtmlMakeInputField("PuIClub", "text", "contract_info_bg", $sPuIClub, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//      HtmlMakeLabel("P&I From:", "ohne_rahmen text_norm contract_info_bg");       // Label P&I From
//      HtmlMakeInputField("PuIFrom", "text", "contract_info_bg", $sPuIFrom, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//      HtmlMakeLabel("P&I Until:", "ohne_rahmen text_norm contract_info_bg");      // Label P&I Until
//      HtmlMakeInputField("PuIUntil", "text", "contract_info_bg", $sPuIUntil, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//      HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");
//      HtmlTrClose();


//---
//- Additionals Zeile 4, 5, 6 + 7 (Freitext fuer additional travel data)
//---
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);              // Leerzeile ausgeben (Abstand)
        HtmlTrOpen();                                               // TR Oeffnen
        HtmlMakeLabel("Additional Voyage information", "ohne_rahmen text_bold", "", $nAnzTabs);
        HtmlTrClose();                                              // TR Schliessen
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);              // Leerzeile ausgeben (Abstand)


//---
//- Embarkation / Disembarkation
//---
        if ($nCtrWithoutPmsc == 0)                                  // Mit PMSC + Abrechnung
        {
            HtmlTrOpen();                                           // TR Oeffnen
            HtmlLeerTd(1, "ohne_rahmen");                           // Leere Tabfelder
            HtmlMakeLabel("Entry Point",                        "ohne_rahmen text_bold contract_info_bg");  // Label Headline Boarding Point
            HtmlMakeLabel("Entry Date <br>(GMT dd.mm.YYYY)",    "ohne_rahmen text_bold contract_info_bg");  // Label Headline Boarding ETA
            HtmlMakeLabel("Entry Time <br>(GMT hh:mm)",         "ohne_rahmen text_bold contract_info_bg");  // Label Headline Boarding Time
            HtmlMakeLabel("Exit Point",                         "ohne_rahmen text_bold contract_info_bg");  // Label Headline DropOff Point
            HtmlMakeLabel("Exit Date <br>(GMT dd.mm.YYYY)",     "ohne_rahmen text_bold contract_info_bg");  // Label Headline DropOff Eta
            HtmlMakeLabel("Exit Time <br>(GMT hh:mm)",          "ohne_rahmen text_bold contract_info_bg");  // Label Headline DropOff Time
            HtmlMakeLabel("Total Time (h:m)",                   "ohne_rahmen text_bold contract_info_bg");  // Label Headline Total Time
            HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen");             // Leere Tabfelder
            HtmlTrClose();                                          // TR schliessen

            if (((is_countable($aContractData) ? count($aContractData) : 0) > 0) &&
                ($nList != TMP_CONTRACTS))
            {
                $aPmscPortData = GetPmscPortDataByContractId($aContractData[$nDefIdx]['ID']);
                //DebugArray($aPmscPortData, "Contracts - ContractsOut - ". __FUNCTION__ ." - ". __LINE__ ." - $aPmscPortData", DEBUG_LOGFILE); // Debugausgabe des Arrays

                $sBoardingPoint = $aPmscPortData[$nDefIdx]['BoardingPoint'];
                $sBoardingEta   = $aPmscPortData[$nDefIdx]['BoardingEta'];
                $sBoardingTime  = $aPmscPortData[$nDefIdx]['BoardingTime'];
                $sDropOffPoint  = $aPmscPortData[$nDefIdx]['DropOffPoint'];
                $sDropOffEta    = $aPmscPortData[$nDefIdx]['DropOffEta'];
                $sDropOffTime   = $aPmscPortData[$nDefIdx]['DropOffTime'];
                $sPmscDbId      = $aPmscPortData[$nDefIdx]['PmscPointsID'];
                $sPmscId        = $aPmscPortData[$nDefIdx]['fk_pmsc'];
            }
            elseif (($sMode == "save") && ($sMsg != ""))
            {
                $sBoardingPoint = SecureInput($aPostData['BoardingPoint']);
                $sBoardingEta   = SecureInput($aPostData['BoardingEta']);
                $sBoardingTime  = SecureInput($aPostData['BoardingTime']);
                $sDropOffPoint  = SecureInput($aPostData['DropOffPoint']);
                $sDropOffEta    = SecureInput($aPostData['DropOffEta']);
                $sDropOffTime   = SecureInput($aPostData['DropOffTime']);
                $sPmscDbId      = SecureInput($aPostData['PmscPointsID']);
                $sPmscId        = SecureInput($aPostData['fk_pmsc']);
            }

            if (($sReadOnly == false) || ($sMode == "edit"))
            {
                $sJsDate        = "onchange=\"javascript:CheckDatum(this.value, this, 0); CalcBordingTimeDiff();\"";
                $sJsTime        = "onchange=\"javascript:CheckZeit(this.value, this); CalcBordingTimeDiff();\"";
                $sJsContrDate   = "onchange=\"javascript:CheckEntryDate(this.value, this, 1); CalcBordingTimeDiff();\"";
            }
            else
                $sJsDate = $sJsTime = "";

            HtmlTrOpen();                                           // TR Oeffnen
            HtmlLeerTd(1, "ohne_rahmen");                           // Leere Tabfelder
            HtmlMakeInputField("BoardingPoint", "text",   "width_140px", $sBoardingPoint,   $sReadOnly, "", "", "",             1, "class='ohne_rahmen'");
            HtmlMakeInputField("BoardingEta",   "text",   "width_80px",  $sBoardingEta,     $sReadOnly, "", "", $sJsContrDate,  1, "class='ohne_rahmen'");
            HtmlMakeInputField("BoardingTime",  "text",   "width_50px",  $sBoardingTime,    $sReadOnly, "", "", $sJsTime,       1, "class='ohne_rahmen'");
            HtmlMakeInputField("DropOffPoint",  "text",   "width_140px", $sDropOffPoint,    $sReadOnly, "", "", "",             1, "class='ohne_rahmen'");
            HtmlMakeInputField("DropOffEta",    "text",   "width_80px",  $sDropOffEta,      $sReadOnly, "", "", $sJsDate,       1, "class='ohne_rahmen'");
            HtmlMakeInputField("DropOffTime",   "text",   "width_50px",  $sDropOffTime,     $sReadOnly, "", "", $sJsTime,       1, "class='ohne_rahmen'");
            $aOnBoardTime = CalculateTimeDiff($sBoardingEta, $sBoardingTime, $sDropOffEta, $sDropOffTime);
            $sOnBoardTime = ($aOnBoardTime['Std'] < 0) ? "" : $aOnBoardTime['Std'].":".$aOnBoardTime['Min'];
            HtmlMakeInputField("TotalTime",     "text",   "width_50px", $sOnBoardTime,  true, "", "", "", 1, "class='ohne_rahmen'");
            HtmlMakeInputField("PmscDbId",      "hidden", "", $sPmscDbId,       true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
            HtmlMakeInputField("UseCondition",  "hidden", "", $sUseCondition,   true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

            if ($nList != NEW_VOYAGE)
                HtmlMakeInputField("PmscId[1]",     "hidden", "", $sPmscId,         true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

            HtmlTrClose();                                          // TR Schliessen
        }
        else                                                        // Ohne PMSC + Abrechnung
        {
            HtmlTrOpen();                                           // TR Oeffnen
            HtmlLeerTd(1, "ohne_rahmen");                           // Leere Tabfelder
            HtmlMakeLabel("Entry Point",                        "ohne_rahmen text_bold contract_info_bg");  // Label Headline Boarding Point
            HtmlMakeLabel("Entry Date <br>(GMT dd.mm.YYYY)",    "ohne_rahmen text_bold contract_info_bg");  // Label Headline Boarding ETA
            HtmlMakeLabel("Exit Point",                         "ohne_rahmen text_bold contract_info_bg");  // Label Headline DropOff Point
            HtmlMakeLabel("Exit Date <br>(GMT dd.mm.YYYY)",     "ohne_rahmen text_bold contract_info_bg");  // Label Headline DropOff Eta
            HtmlMakeLabel("Total Time (days)",                  "ohne_rahmen text_bold contract_info_bg");  // Label Headline Total Time
            HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");             // Leere Tabfelder
            HtmlTrClose();                                          // TR schliessen

            if (((is_countable($aContractData) ? count($aContractData) : 0) > 0) &&
                ($nList != TMP_CONTRACTS))
            {
                $aPmscPortData = GetPmscPortDataByContractId($aContractData[$nDefIdx]['ID']);
                //DebugArray($aPmscPortData, "Contracts - ContractsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aPmscPortData", DEBUG_LOGFILE);  // Debugausgabe des Arrays

                $sBoardingPoint = $aPmscPortData[$nDefIdx]['BoardingPoint'];
                $sBoardingEta   = $aPmscPortData[$nDefIdx]['BoardingEta'];
                $sDropOffPoint  = $aPmscPortData[$nDefIdx]['DropOffPoint'];
                $sDropOffEta    = $aPmscPortData[$nDefIdx]['DropOffEta'];
                $sPmscDbId      = $aPmscPortData[$nDefIdx]['PmscPointsID'];
                $sPmscId        = $aPmscPortData[$nDefIdx]['fk_pmsc'];
            }
            elseif (($sMode == "save") && ($sMsg != ""))
            {
                $sBoardingPoint = SecureInput($aPostData['BoardingPoint']);
                $sBoardingEta   = SecureInput($aPostData['BoardingEta']);
                $sDropOffPoint  = SecureInput($aPostData['DropOffPoint']);
                $sDropOffEta    = SecureInput($aPostData['DropOffEta']);
                $sPmscDbId      = SecureInput($aPostData['PmscPointsID']);
                $sPmscId        = SecureInput($aPostData['fk_pmsc']);
            }

            if (($sReadOnly == false) || ($sMode == "edit"))
            {
                $sJsDate        = "onchange=\"javascript:CheckDatum(this.value, this, 0); CalcBordingTimeDiff();\"";
                $sJsTime        = "onchange=\"javascript:CheckZeit(this.value, this); CalcBordingTimeDiff();\"";
                $sJsContrDate   = "onchange=\"javascript:CheckEntryDate(this.value, this, 1); CalcBordingTimeDiff();\"";
            }
            else
                $sJsDate = $sJsTime = "";

            HtmlTrOpen();                                           // TR Oeffnen
            HtmlLeerTd(1, "ohne_rahmen");                           // Leere Tabfelder
            HtmlMakeInputField("BoardingPoint", "text",   "width_140px", $sBoardingPoint,   $sReadOnly, "", "", "",             1, "class='ohne_rahmen'");
            HtmlMakeInputField("BoardingEta",   "text",   "width_80px",  $sBoardingEta,     $sReadOnly, "", "", $sJsContrDate,  1, "class='ohne_rahmen'");
            HtmlMakeInputField("DropOffPoint",  "text",   "width_140px", $sDropOffPoint,    $sReadOnly, "", "", "",             1, "class='ohne_rahmen'");
            HtmlMakeInputField("DropOffEta",    "text",   "width_80px",  $sDropOffEta,      $sReadOnly, "", "", $sJsDate,       1, "class='ohne_rahmen'");
            $aOnBoardTime = CalculateTimeDiff($sBoardingEta, "00:00", $sDropOffEta, "00:00", [], true);
            $sOnBoardTime = $aOnBoardTime['Tag'];
            //ProtocN("Contracts: sOnBoardTime", $sOnBoardTime, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            HtmlMakeInputField("TotalTime",     "text",   "width_50px", $sOnBoardTime,  true, "", "", "", 1, "class='ohne_rahmen'");
            HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");             // Leere Tabfelder
            HtmlMakeInputField("PmscDbId",      "hidden", "", $sPmscDbId,       true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
            HtmlMakeInputField("UseCondition",  "hidden", "", $sUseCondition,   true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

            if ($nList != NEW_VOYAGE)
                HtmlMakeInputField("PmscId[1]",     "hidden", "", $sPmscId,         true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

            HtmlTrClose();                                          // TR Schliessen
        }

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 10);             // Leerzeile ausgeben (Abstand)


//---
//- Actual / Nationality
//---
        HtmlTrOpen();                                               // TR Oeffnen
        $nTabIndex++;
        HtmlMakeLabel("Actual:", "ohne_rahmen text_norm", "", 1);   // Actual Freeboard
        HtmlMakeLabel("freeboard (meter):", "ohne_rahmen text_norm", "text-align:right;", 1);   // Actual Freeboard
        HtmlMakeInputField("ActFreeboard", "text", "width_60px", $nActFreeboard, $sReadOnly, "", "", "onchange=\"javascript:CheckFreeboard(this.value, this.id);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

        $nTabIndex++;
        HtmlMakeLabel("max. Speed (knots):", "ohne_rahmen text_norm", "text-align:right;", 1);      // Actual Speed
        HtmlMakeInputField("ActSpeed", "text", "width_60px", $sActSpeed, $sReadOnly, "", "", "onchange=\"javascript:CheckSpeed(this.value, this.id);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
        HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");
        HtmlTrClose();                                              // TR Schliessen

        HtmlTrOpen();                                               // TR Oeffnen
        HtmlMakeLabel("Nationality:", "ohne_rahmen text_norm", "", 1);                          // Nationalitaet
        HtmlMakeLabel("Captain:", "ohne_rahmen text_norm", "text-align:right;", 1);             // Captain
        HtmlMakeInputField("NatCaptain", "text", "", $sNatCaptain, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

        HtmlMakeLabel("Officers:", "ohne_rahmen text_norm", "text-align:right;", 1);            // Offiziere
        HtmlMakeInputField("NatOfficers", "text", "", $sNatOfficers, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

        HtmlMakeLabel("Crew:", "ohne_rahmen text_norm", "text-align:right;", 1);                // Crew
        HtmlMakeInputField("NatCrew", "text", "width_85pr", $sNatCrew, $sReadOnly, "", "", "", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
        HtmlTrClose();                                              // TR Schliessen


//---
//- PMP4
//---
        HtmlTrOpen();                                               // TR Oeffnen
        HtmlMakeLabel("BMP5 adequately applied:", "ohne_rahmen text_norm", "", 1, $bMandatory); // Vessel Conform BMP4

        if ($sReadOnly == true)
        {
            if (($sBmp4YesNo == "Yes") || ($sBmp4YesNo == 1))
            {
                $sBmp4Yes = "Yes: <img src='images/radio_on.png' border=0>";
                $sBmp4No  = "No: <img src='images/radio_off.png' border=0>";
                HtmlMakeInputField("Bmp4YesNo", "hidden", "", "Yes");
            }
            else
            {
                $sBmp4Yes = "Yes: <img src='images/radio_off.png' border=0>";
                $sBmp4No  = "No: <img src='images/radio_on.png' border=0>";
                HtmlMakeInputField("Bmp4YesNo", "hidden", "", "No");
            }

            HtmlMakeLabel($sBmp4Yes, "ohne_rahmen text_norm", "text-align:right;", 1);
            HtmlMakeLabel($sBmp4No,  "ohne_rahmen text_norm", "", 1);
        }
        else
        {
            ($sBmp4YesNo == 'Yes') || ($sBmp4YesNo == 1) ? $sBmp4YesChecked = " checked='checked' " : "";
            ($sBmp4YesNo == 'No')  || ($sBmp4YesNo == 0) ? $sBmp4NoChecked  = " checked='checked' " : "";
            HtmlMakeInputField("Bmp4YesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "text-align:right;", $sBmp4YesChecked, "", 1, "class='ohne_rahmen text_norm' style='text-align:right;'");
            HtmlMakeInputField("Bmp4YesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sBmp4NoChecked,  "", 1, "class='ohne_rahmen text_norm'");
        }


//---
//- Firearms
//---
        if ($nCtrWithoutPmsc == 0)                                  // Mit PMSC + Abrechnung
        {
            HtmlMakeLabel("Fire arms requested?:", "ohne_rahmen text_norm", "text-align:right;", 1, $bMandatory);   // Fire Arms

            if ($sReadOnly == true)
            {
                if (($sFaYesNo == "Yes") || ($sFaYesNo == 1))
                {
                    $sFaYes = "Yes: <img src='images/radio_on.png' border=0>";
                    $sFaNo  = "No: <img src='images/radio_off.png' border=0>";
                    HtmlMakeInputField("FaYesNo", "hidden", "", "Yes");
                }
                else
                {
                    $sFaYes = "Yes: <img src='images/radio_off.png' border=0>";
                    $sFaNo  = "No: <img src='images/radio_on.png' border=0>";
                    HtmlMakeInputField("FaYesNo", "hidden", "", "No");
                }

                HtmlMakeLabel($sFaYes, "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($sFaNo,  "ohne_rahmen text_norm", "", 1);
            }
            else
            {
                ($sFaYesNo == 'Yes') || ($sFaYesNo == 1) ? $sFaChecked = " checked='checked' " : "";
                ($sFaYesNo == 'No')  || ($sFaYesNo == 0) ? $sFaNoChecked  = " checked='checked' "   : "";
                HtmlMakeInputField("FaYesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "", $sFaChecked, "", 1, "class='ohne_rahmen text_norm'");
                HtmlMakeInputField("FaYesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sFaNoChecked,  "", 1, "class='ohne_rahmen text_norm'");
            }
            HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");
        }
        else                                                        // Ohne PMSC + Abrechnung
        {
            HtmlMakeLabel("Unarmed Transit", "ohne_rahmen text_norm", "text-align:right;", 1);  // Fire Arms
            HtmlLeerTd(($nAnzTabs - 1), "ohne_rahmen");
        }
        HtmlTrClose();                                              // TR Schliessen

        HtmlTrOpen();                                               // TR Oeffnen
        $nTabIndex++;
        HtmlMakeLabel("Any other information:", "ohne_rahmen text_norm", "", 2);    // Any other information
        HtmlMakeInputField("ActInformation", "text", "width_95pr", $sActInformation, $sReadOnly, "", "", "", 6, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
        HtmlTrClose();                                              // TR Schliessen
    }


//---
//- PMSC Auswahl
//---
    if ((($nList == NEW_VOYAGE) ||                                  // neuer Kontrakt
        ($nList == TMP_CONTRACTS)) &&                               // Temp Kontrakt
        ($nCtrWithoutPmsc == 0))                                    // PMSC Auswahl nicht deaktiviert
    {
        $aPmsc    = [];                                        // Leeres Array anlegen
        $aPmscTmp = [];                                        // Leeres Array anlegen

        HtmlTrOpen();                                               // TR Oeffnen
        HtmlMakeLabel("Select PMSC:", "ohne_rahmen text_norm", "", 1, $bMandatory); // Label Select PMSC

        //ProtocN("Contracts: nReederID", $nReederID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($nReederID > 0)
            $aPmsc = GetPmsc($nReederID, $nWaIoRegion);

        if ($nTmpContractId > 0)
            $aPmscTmp = GetTmpPmsc($nTmpContractId);

        //DebugArray($aPmsc, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPmsc", DEBUG_LOGFILE); // Debugausgabe des Arrays
        //DebugArray($aPmscTmp, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPmscTmp", DEBUG_LOGFILE);   // Debugausgabe des Arrays

        if ((is_countable($aPmsc) ? count($aPmsc) : 0) > 0)
        {
            $nPmscCount = 0;
            $aPmscKeys = [];
            $nMinAnzTerms = $nWaIoRegion == WESTAFRICA ? 1 : 3;

            foreach ($aPmsc AS $nPmscKey => $aPmscEntry)
            {
                //ProtocN("Contracts: nPmscKey", $nPmscKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: aPmscEntry['PmscID']", $aPmscEntry['PmscID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: aPmscEntry['PmscName']", $aPmscEntry['PmscName'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: nMinAnzTerms", $nMinAnzTerms, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                $aCheckTerms = CheckTermsByCompanyId($aPmscEntry['PmscID'], $nWaIoRegion);  // pruefen, ob Terms vorliegen
                //DebugArray($aCheckTerms, "Contracts - ContractsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aCheckTerms", DEBUG_LOGFILE);  // Debugausgabe des Arrays
                //ProtocN("Contracts: count(aCheckTerms)", count($aCheckTerms), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ((is_countable($aCheckTerms) ? count($aCheckTerms) : 0) < $nMinAnzTerms)            // Je nach Region muessen min Anz Terms sein
                    continue;                                       // sonst uebergehen, womit auch gleich Depot PMSC rausfallen

                //ProtocN("Contracts: nPmscKey", $nPmscKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: nPmscCount", $nPmscCount, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                if (($nPmscKey > 1) && ($nPmscCount == 3))
                {
                    HtmlLeerTd(1, "ohne_rahmen");                   // Leeres Feld
                    HtmlTrClose();                                  // TR Schliessen
                    $nPmscCount = 0;
                    HtmlTrOpen();                                   // TR Oeffnen
                    HtmlLeerTd(1, "ohne_rahmen");                   // Leeres Feld
                }

                $sChk = "";
                if ((is_countable($aPmscTmp) ? count($aPmscTmp) : 0) > 0)                           // nur wenn Temp Array vorhanden
                {
                    foreach ($aPmscTmp AS $nPmscTmpKey => $aPmscTmpEntry)
                    {
                        //ProtocN("Contracts: aPmscEntry['PmscID']", $aPmscEntry['PmscID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //ProtocN("Contracts: aPmscTmpEntry['PmscID']", $aPmscTmpEntry['PmscID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        if ($aPmscEntry['PmscID'] == $aPmscTmpEntry['PmscID'])
                        {
                            $sChk = "checked='checked'";
                            break;
                        }
                        //ProtocN("Contracts: sChk", $sChk, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    } // foreach
                }

                //ProtocN("Contracts: aPmscEntry['PmscID']", $aPmscEntry['PmscID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                echo "<TD class='ohne_rahmen text_bold' colspan='2'> <INPUT type='checkbox' name='PmscId[". $nPmscKey ."]' id='PmscId[". $nPmscKey ."]' value='". $aPmscEntry['PmscID'] ."' ". $sChk .">  ". $aPmscEntry['PmscName'] ." </TD>\n";
                $aPmscKeys[] = $nPmscKey;                           // Key in Array speichern
                $nPmscCount++;
            } // foreach

            HtmlMakeInputField("UseCondition", "hidden", "", 3, $sReadOnly, "", "", "", 1);

            if ($nPmscCount < 3)
            {
                //ProtocN("Contracts: nAnzTabs", $nAnzTabs, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: ($nAnzTabs - (($nPmscCount * 2) + 2))", ($nAnzTabs -(($nPmscCount * 2) + 1)), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                HtmlLeerTd(($nAnzTabs - (($nPmscCount * 2) + 2)), "ohne_rahmen");   // Leere Felder
            }

            echo "<script type='text/javascript'> var aPmscKeys = ". json_encode($aPmscKeys, JSON_THROW_ON_ERROR) ."; </script>";
            //ProtocN("Contracts: nPmscKey", $nPmscKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            //DebugArray($aPmscKeys, "Contracts - ContractsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aPmscKeys", DEBUG_LOGFILE);  // Debugausgabe des Arrays
            HtmlMakeInputField("SelAllPmsc", "button", "button_border", "Select all PMSC", true, "", "", "onclick=\"javascript:SetAllPmscCheck(this, ". $nPmscKey .");\"", 1, "class='ohne_rahmen'");
        }
        else
            HtmlMakeLabel("No PMSC", "ohne_rahmen text_bold_rot", "", ($nAnzTabs - 1));     // Hinweis

        HtmlTrClose();                                              // TR Schliessen
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);              // Leerzeile ausgeben (Abstand)
    }



    if ($bCancelContract == false)                                  // Anzeigen, wenn nicht im Modus Cancel
    {


//---
//- Embarkation Time Update
//---
        if ($nCtrWithoutPmsc == 0)                                  // Nur wenn mit PMSC + Abrechnung
        {
            if ($nList == CONCLUDED_CONTRACTS)                      // Nur anzeigen, wenn concluded
            {
                if (($nList == CONCLUDED_CONTRACTS) &&              // Nur bei Concluded Contracts
                    ($sMode == "edit_concluded") &&                 // und Edit Conclude
                    (($sRoleID == CLIENT_BROKER) ||                 // und Broker
                     ($sRoleID == CLIENT_REEDER)))                  // oder Reeder
                {
                    $bAprxUpdateReadonly120 = (($sDate96 != "") && ($sTime96 != "")) ? true : false;
                    $bAprxUpdateReadonly96  = (($sDate72 != "") && ($sTime72 != "")) ? true : false;
                    $bAprxUpdateReadonly72  = (($sDate48 != "") && ($sTime48 != "")) ? true : false;
                    $bAprxUpdateReadonly48  = (($sDate24 != "") && ($sTime24 != "")) ? true : false;
                    $bAprxUpdateReadonly24  = $aContractData[$nDefIdx]['DateTime24Close'] == 1 ? true : false;
                }
                else
                {
                    $bAprxUpdateReadonly120 = $bAprxUpdateReadonly96 = $bAprxUpdateReadonly72 = $bAprxUpdateReadonly48 = $bAprxUpdateReadonly24 = true;
                }

                HtmlTrOpen();                                       // TR oeffnen
                HtmlMakeLabel("Entry ETA Update:", "ohne_rahmen text_norm");
                echo "<TD colspan='". ($nAnzTabs - 1) ."' class='ohne_rahmen'>\n";
                echo "<TABLE id='TimeUpdateTable' style='border:1px dotted Gray;'>\n";

                HtmlTrOpen();                                       // TR oeffnen
                echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 120 hour notice</TH>\n";
                echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 96 hour notice</TH>\n";
                echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 72 hour notice</TH>\n";
                echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 48 hour notice</TH>\n";
                echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 24 hour notice</TH>\n";
                HtmlTrClose();                                      // TR schliessen

                HtmlTrOpen();                                       // TR oeffnen
                HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 120 Std Date
                HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 120 Std Time
                HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 96 Std Date
                HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 96 Std Time
                HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 72 Std Date
                HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 72 Std Time
                HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 48 Std Date
                HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 48 Std Time
                HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 24 Std Date
                HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px"); // Label 24 Std Time
                HtmlTrClose();                                      // TR schliessen

                HtmlTrOpen();                                       // TR oeffnen
                HtmlMakeInputField("Date120", "text", "width_70px", $sDate120, $bAprxUpdateReadonly120, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"", 1, "class='ohne_rahmen'");
                HtmlMakeInputField("Time120", "text", "width_40px", $sTime120, $bAprxUpdateReadonly120, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",     1, "class='ohne_rahmen'");
                HtmlMakeInputField("Date96", "text", "width_70px", $sDate96, $bAprxUpdateReadonly96, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",    1, "class='ohne_rahmen'");
                HtmlMakeInputField("Time96", "text", "width_40px", $sTime96, $bAprxUpdateReadonly96, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",        1, "class='ohne_rahmen'");
                HtmlMakeInputField("Date72", "text", "width_70px", $sDate72, $bAprxUpdateReadonly72, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",    1, "class='ohne_rahmen'");
                HtmlMakeInputField("Time72", "text", "width_40px", $sTime72, $bAprxUpdateReadonly72, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",        1, "class='ohne_rahmen'");
                HtmlMakeInputField("Date48", "text", "width_70px", $sDate48, $bAprxUpdateReadonly48, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",    1, "class='ohne_rahmen'");
                HtmlMakeInputField("Time48", "text", "width_40px", $sTime48, $bAprxUpdateReadonly48, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",        1, "class='ohne_rahmen'");
                HtmlMakeInputField("Date24", "text", "width_70px", $sDate24, $bAprxUpdateReadonly24, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",    1, "class='ohne_rahmen'");
                HtmlMakeInputField("Time24", "text", "width_40px", $sTime24, $bAprxUpdateReadonly24, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",        1, "class='ohne_rahmen'");
                HtmlTrClose();                                      // TR schliessen

                echo "</TABLE>\n";
                echo "</TD>\n";
                HtmlTrClose();                                      // TR schliessen
            }
        }


//---
//- Transit via Ports
//---
        HtmlTrOpen();
        HtmlMakeInputField("ViaPortApxChange", "hidden", "", "0");      // Status Merker
        HtmlMakeLabel("Transit via ports:", "ohne_rahmen text_norm");   // Label Via Ports
        echo "<TD colspan='". ($nAnzTabs - 1) ."' class='ohne_rahmen'>\n";
        echo "<TABLE id='ViaPortTable' style='border:1px dotted Gray;'>\n";

        HtmlTrOpen();
        HtmlMakeLabel("Port", "ohne_rahmen text_bold contract_info_bg"); // Label Port
        HtmlMakeLabel("ETA", "ohne_rahmen text_bold contract_info_bg");  // Label ETA
        HtmlMakeLabel("ETD", "ohne_rahmen text_bold contract_info_bg");  // Label ETD
        HtmlLeerTd(1, "ohne_rahmen contract_info_bg");                   // Leeres Feld
        HtmlTrClose();

        if ($nList == TMP_CONTRACTS)                                // Temp Kontrakte
            $aViaPorts = GetTmpViaPorts($nTmpContractId);           // Via Ports aus DB lesen

        if ((($sReadOnly == false) &&                               // ReadOnly aus
            ($sMode != "edit")) ||                                  // Mode nicht edit
            (($nList == TMP_CONTRACTS) &&
            ((is_countable($aViaPorts) ? count($aViaPorts) : 0) == 0)))
        {
            if (($sMode == "save") && ($sMsg != ""))
            {
                foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
                {
                    HtmlTrOpen();
                    HtmlMakeInputField("ViaPort[". $nViaKey ."]",       "text", "", $aPostData['ViaPort'][$nViaKey],        false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
                    HtmlMakeInputField("ViaPortEta[". $nViaKey ."]",    "text", "width_70px", $aPostData['ViaPortEta'][$nViaKey],       false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
                    HtmlMakeInputField("ViaPortEtd[". $nViaKey ."]",    "text", "width_70px", $aPostData['ViaPortEtd'][$nViaKey],   false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
                    HtmlLeerTd(1, "ohne_rahmen");                   // Leeres Feld
                    HtmlTrClose();
                } // foreach
            }
            else
            {
                HtmlTrOpen();
                $nTabIndex++;
                HtmlMakeInputField("ViaPort[]",         "text", "",             "none", false, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
                HtmlMakeInputField("ViaPortEta[]",      "text", "width_70px",   "",     false, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
                HtmlMakeInputField("ViaPortEtd[]",      "text", "width_70px",   "",     false, "", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
                HtmlMakeInputField("ViaPortButton", "button", "button_border", "add", true, "", "", "onclick=\"javascript:AddViaPortField();\"", 1, "class='ohne_rahmen'");
                HtmlTrClose();
            }
        }
        else                                                        // Via Port auflisten
        {
            if (($nList != TMP_CONTRACTS) &&                        // Nicht Temp Kontrakte
                ($nCDBID > 0))                                      // CDBID vorhanden
                $aViaPorts = GetViaPorts($nCDBID);                  // Via Pors aus DB holen

            //DebugArray($aViaPorts, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aViaPorts");

            if ((is_countable($aViaPorts) ? count($aViaPorts) : 0) > 0)                              // Via Ports vorhanden ?
            {
                foreach ($aViaPorts AS $aViaPortEntry)                  // Alle Via Ports durchlaufen
                {
                    $sPortName = $nList == TMP_CONTRACTS ? $aViaPortEntry['ViaPort'] : $aViaPortEntry['Port'];
                    HtmlTrOpen();
                    if ($sReadOnly == false)                            // Edit
                    {
                        $nTabIndex++;
                        HtmlMakeInputField("ViaPort[". $aViaPortEntry['ViaLfdNr'] ."]",         "text", "",          $sPortName,                    false, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
                        HtmlMakeInputField("ViaPortEta[". $aViaPortEntry['ViaLfdNr'] ."]",      "text", "width_70px", $aViaPortEntry['Eta'],        false, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
                        HtmlMakeInputField("ViaPortEtd[". $aViaPortEntry['ViaLfdNr'] ."]",      "text", "width_70px", $aViaPortEntry['Etd'],        false, "", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
                        HtmlLeerTd(1, "ohne_rahmen");                   // Leeres Feld
                    }
                    else
                    {
                        HtmlMakeInputField("ViaPort[". $aViaPortEntry['ViaLfdNr'] ."]",         "text", "contract_info_bg",            $sPortName,                  true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
                        HtmlMakeInputField("ViaPortEta[". $aViaPortEntry['ViaLfdNr'] ."]",      "text", "contract_info_bg width_70px", $aViaPortEntry['Eta'],       true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
                        HtmlMakeInputField("ViaPortEtd[". $aViaPortEntry['ViaLfdNr'] ."]",      "text", "contract_info_bg width_70px", $aViaPortEntry['Etd'],       true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
                        HtmlLeerTd(1, "ohne_rahmen");                   // Leeres Feld
                    }
                    HtmlTrClose();
                } // foreach
            }
        }

        echo "</TABLE>\n";
        echo "</TD>\n";
        HtmlTrClose();
    }

    HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 1);                  // Leerzeile
    HtmlSubTableEnd();


    if ($bCancelContract == false)                                  // Anzeigen, wenn nicht im Modus Cancel
    {
        if ($nCtrWithoutPmsc == 0)                                  // Mit PMSC + Abrechnung
        {
            if ($nList != TMP_CONTRACTS)                            //  und wenn nicht Temp Kontrakt
            {
//---
//- Buttonblock
//---
                $nAnzTabs = 17;
                HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Buttonblock", "", 0, 12);
                HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");


//---
//- Pricing
//---
                if ((($sRoleID != "") ||
                    ($bPricing == true)) &&
                    ($nList != NEW_VOYAGE))
                {
                    $aPricings = GetAnzPricingDetails($nCDBID);
                    //DebugArray($aPricings, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPricings", DEBUG_LOGFILE); // Debugausgabe des Arrays

                    $nAnzPricingDetails = is_countable($aPricings) ? count($aPricings) : 0;
                    HtmlTrOpen();
                    HtmlMakeLabel("Pricing Details", "ohne_rahmen text_bold", "text-align:left;", 6);   // Label Pricing Details

                    if (($sRoleID == CLIENT_PMSC) &&                // Nur PMSC
                        (($nList == CONTRACTED_VOYAGES) ||          // Nur bei Proposed
                         ($nList == PROPOSED_CONTRACTS)) &&
                        (($aContractData[$nDefIdx]['ConcludedByPmsc'] == "") &&
                         ($aContractData[$nDefIdx]['ConcludedBySo'] == "")))                        // -"-
                        HtmlMakeInputField("AddPricingDetails", "button", "button_border", "Add Proposal", true, "", "", "onclick=\"javascript:ContractPricingDetails('". $nMenuID ."', '". $sRoleID ."', '0:0', '". $nList ."');\"", 2, "class='ohne_rahmen'");
                    else
                        HtmlLeerTd(2, "ohne_rahmen");               // Leere Tabs

                    $i = 0;                                         // Propose (Tab) Zaehler

                    foreach ($aPricings AS $nKey => $aPricingEntry)
                    {
                        $i++;                                       // Zaehler erhoehen

                        if ($aContractData[$nDefIdx]['ConcludedBySo'] != "")
                        {
                            if ($aPricingEntry['ID'] == $aContractData[$nDefIdx]['ConcludeWithPricingID'])
                                $sPricingButtonColor = "background-color:#00FF00;";
                            else
                                $sPricingButtonColor = "background-color:#FF0000;";
                        }
                        else
                        {
                            if (($aContractData[$nDefIdx]['DeclinedByPmsc'] == "") &&
                                ($aContractData[$nDefIdx]['DeclinedBySo'] == "") &&
                                ($aContractData[$nDefIdx]['Withdrawn'] == ""))
                                $sPricingButtonColor = "background-color:#FFFF00;";
                            else
                                $sPricingButtonColor = "";
                        }

                        HtmlMakeInputField("PricingDetails", "button", "button_border", "Proposal ".$nKey, true, $sPricingButtonColor, "", "onclick=\"javascript:ContractPricingDetails('". $nMenuID ."', '". $sRoleID ."', '". $aPricingEntry['ID'].":".$nKey ."', '". $nList ."');\"", 2, "class='ohne_rahmen'");
                    } // foreach

                    HtmlLeerTd((($nAnzTabs - 8) - $i), "ohne_rahmen");  // Leere Tabs
                    HtmlTrClose();                                  // TR schliessen
                }


//---
//- MRQ Terms
//---
                HtmlTrOpen();                                       // TR Oeffnen
                $sMrqTermText = "This contract is subject to following Terms.";
                HtmlMakeLabel($sMrqTermText, "ohne_rahmen text_bold", "text-align:left;", 6);   // Label Button ShipOwner/Broker Terms

                if ($nWaIoRegion == INDIANOCEAN)                    // Region Indian Ocean
                {
                    for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)
                    {
                        $sTermFeldName = "MrqTermsID".$nTermNr;                         // Feldnamen erzeugen
                        //ProtocN("Contracts: sTermFeldName", $sTermFeldName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //DebugArray($aContractData, "Contracts - ContractTermsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);  // Debugausgabe des Arrays
                        $nTermId = $aContractData[$nDefIdx][$sTermFeldName];            // TermID ermitteln
                        $aTerms = $nTermId != "" ? GetTermsById($nTermId) : [];    // Meine Terms aus DB lesen
                        //DebugArray($aTerms, "Contracts - ContractTermsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms", DEBUG_LOGFILE);    // Debugausgabe des Arrays

                        if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                     // Button anzeigen, wenn Term vorhanden
                        {
                            $sTermText = $aTerms[$nDefIdx]['ButtonText'];   // Button Text ermitteln

                            if (str_replace(' ', '', strtoupper($sTermText)) == "MRQGUARDCON")  // MRQ Guardcon - Button auf ausgefuellte Page 1
                            {
                                HtmlMakeInputField("MRQTerms".$nTermNr, "button", "button_border", $aTerms[$nDefIdx]['ButtonText'], true, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sTermText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:ViewTermGuardconP1('". $nMenuID ."', '". $nList ."', '". $sCoId ."', '". $nCDBID ."');\"", 4, "class='ohne_rahmen'");
                            }
                            else                                    // Button auf Term
                            {
                                HtmlMakeInputField("MRQTerms".$nTermNr, "button", "button_border", $aTerms[$nDefIdx]['ButtonText'], true, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sTermText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:ViewTerms('". $aTerms[$nDefIdx]['path'] ."', '". $aTerms[$nDefIdx]['filename'] ."');\"", 4, "class='ohne_rahmen'");
                            }

                            HtmlMakeInputField("MrqTermsId".$nTermNr, "hidden", "", $aTerms[$nDefIdx]['ID'], $sReadOnly, "", "", "", 2);
                        }
                        else
                            HtmlLeerTd(4, "ohne_rahmen");           // Leeres Tab
                    } // for
                }
                else                                                // Region West Africa
                {
                    $sTermFeldName = "PmscTermsId";                 // Feldnamen erzeugen
                    //ProtocN("Contracts: sTermFeldName", $sTermFeldName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    //DebugArray($aContractData, "Contracts - ContractTermsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);  // Debugausgabe des Arrays
                    $nTermId = $aContractData[$nDefIdx][$sTermFeldName];            // TermID ermitteln
                    $aTerms = $nTermId != "" ? GetTermsById($nTermId) : [];    // Meine Terms aus DB lesen
                    //DebugArray($aTerms, "Contracts - ContractTermsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms", DEBUG_LOGFILE);    // Debugausgabe des Arrays

                    if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                         // Button anzeigen, wenn Term vorhanden
                    {
                        HtmlMakeInputField("PmscTerms", "button", "button_border", $aTerms[$nDefIdx]['ButtonText'], true, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sTermText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:ViewTerms('". $aTerms[$nDefIdx]['path'] ."', '". $aTerms[$nDefIdx]['filename'] ."');\"", 4, "class='ohne_rahmen'");
                        HtmlMakeInputField("PmscTerms", "hidden", "", $aTerms[$nDefIdx]['ID'], $sReadOnly, "", "", "", 2);
                        HtmlLeerTd(7, "ohne_rahmen");               // Leeres Tab
                    }
                }
                HtmlTrClose();                                      // TR Schliessen


//---
//- My Terms
//---
                if (($nList != NEW_VOYAGE) &&
                    ($sMode != "edit") &&
                    ($aContractData[$nDefIdx]['Withdrawn'] == ""))
                {
                    $sButtonText = "Specific contract modifications";
                    HtmlTrOpen();                                       // TR Oeffnen
                    HtmlMakeLabel("Following Specific Modifications to the Standard terms apply:", "ohne_rahmen text_bold", "", 6);
                    $aContractTerms = GetContractTerms($nCDBID);        // Contract Terms aus DB lesen
                    //DebugArray($aContractTerms, "Contracts - ContractTermsOut - ". __FUNCTION__ ." - ". __LINE__ ." - aContractTerms", DEBUG_LOGFILE);    // Debugausgabe des Arrays

                    $nAnzOpenTerms = GetContractSpecTermsOpenStatus($sRoleID, $aContractData[$nDefIdx]['ID']); // Anz nicht concluded Term ermitteln
                    //ProtocN("Contracts: nAnzOpenTerms", $nAnzOpenTerms, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    HtmlMakeInputField("AnzOpenTerms", "hidden", "", $nAnzOpenTerms, true);     // Sperren wenn nicht alle Terms concluded

                    if ((is_countable($aContractTerms) ? count($aContractTerms) : 0) > 0)
                    {
                        $sRemarkText = "There are Specific Modifications";
                        $sRemarkStyle = "background-color:#00FF00";
                    }
                    else
                    {
                        $sRemarkText = "There are no Specific Modifications";
                        $sRemarkStyle = "";
                    }

                    HtmlMakeInputField("Terms", "button", "button_border", $sButtonText, true, $sRemarkStyle, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sRemarkText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:OpenTerms('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $_GET['p'] ."', '". $sCoId ."', '". $aTmpArg['Back2Report'] ."', '". $nWestafrica ."', '". $nIndianOcean ."');\"", 4, "class='ohne_rahmen'");
                    HtmlLeerTd(($nAnzTabs - 10), "ohne_rahmen");    // Leere Tabs
                    HtmlTrClose();                                  // TR Schliessen


//---
//- Amended Files
//---
                    if ($nWaIoRegion == WESTAFRICA)                 // Region West Africa
                    {
                        if ($_SESSION['TmpShow'] == 0)              // Tmp Show Access bekommt keine Buttons
                        {
                            HtmlTrOpen();                           // TR Oeffnen
                            HtmlMakeLabel("Amended Files:", "ohne_rahmen text_bold", "", 6);
                            $sAfPath    = "uploads/Contracts/". $aContractData[$nDefIdx]['ID'] ."/terms/";

                            if ((($sRoleID == CLIENT_PMSC) ||       // Nur PMSC
                                ($sRoleID == CLIENT_MRQ)) &&        //  + MRQ darf uploaden
                                ($nList == PROPOSED_CONTRACTS))     // so lange Propose Status
                            {
                                HtmlMakeInputField("AmendedAny",        "button", "button_border", "Add. Information",  true, "", "", "onclick=\"javascript:ContractOpenUpload('". $nMenuID ."', 'AMENDED_ANY',      '". $aContractData[$nDefIdx]['ID'] ."', '". $sOriginalFile ."');\"", 2, "class='ohne_rahmen'");
                            }
                            else
                            {
                                if ($aContractData[$nDefIdx]['AmendedAny'] != "")
                                    HtmlMakeLabel("Any:", "ohne_rahmen text_norm", "text-align:right", 1);
                                else
                                    HtmlLeerTd(1, "ohne_rahmen");   // Leere Tabs
                            }

                            if ($aContractData[$nDefIdx]['AmendedAny'] != "")
                                HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sAfPath, $aContractData[$nDefIdx]['AmendedAny'], 15, 15, 0), "width_40px ohne_rahmen text_norm", "text-align:center;", 1);
                            else
                                HtmlLeerTd(1, "ohne_rahmen");       // Leere Tabs

                            HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen"); // Leere Tabs
                            HtmlTrClose();                          // TR Schliessen
                        }
                    }
                }


//---
//- Vertragsbuttons
//---
                $nColAnz        = 0;
                $bConcludeSO    = false;
                $bDeclineSO     = false;
                $bConcludePmsc  = false;
                $bDeclinePmsc   = false;
                $bWithdrawn     = false;
                $sHinweisSo     = "";
                $sHinweisPmsc   = "";

                if ($_SESSION['TmpShow'] == 0)                      // Tmp Show Access bekommt keine Buttons
                {
                    HtmlTrOpen();                                   // TR oeffnen

                    if ((($nList != NEW_VOYAGE) &&                  // bestehender Contract
                        ($sMode != "edit")) &&                      // Anzeigemodus (nicht edit)
                        (($sRoleID == CLIENT_BROKER) ||                             // oder Broker
                        ($sRoleID == CLIENT_REEDER) ||                             // oder Reeder
                        ($sRoleID == CLIENT_PMSC)))              // oder Reeder
                    {
                        if (($nList == CONCLUDED_CONTRACTS) ||
                            ($aContractData[$nDefIdx]['ConcludedBySo'] != ""))
                        {
                            foreach ($aPricings AS $nKey => $aPricingEntry)
                            {
                                if ($aPricingEntry['ID'] == $aContractData[$nDefIdx]['ConcludeWithPricingID'])
                                {
                                    $nProposalNr = $nKey;
                                    HtmlMakeInputField("ConcludeWithPricingId", "hidden", "", $aPricingEntry['ID']);  // Pricing ID Merker
                                }
                            } // foreach

                            if (($nCtrStatWithdrawn == false) &&
                                ($nCtrStatDeclineBySo == false) &&
                                ($nCtrStatDeclideByPmsc == false))
                                echo "<TD colspan='6' class='ohne_rahmen text_bold'>Contract:&nbsp; Concluded with Proposal ". $nProposalNr ." </TD>\n";
                            else
                                echo "<TD colspan='6' class='ohne_rahmen text_bold'>Contract:&nbsp;</TD>\n";
                        }
                        else
                        {
                            if (($sRoleID == CLIENT_BROKER) ||      // Nur Broker
                                ($sRoleID == CLIENT_REEDER))        // oder Reeder
                            {
                                echo "<TD colspan='6' class='ohne_rahmen text_bold'>Contract:&nbsp;\n";
                                $aSelProposal = [];

                                for ($i = 1; $i <= $nAnzPricingDetails; $i++)
                                {
                                    $sTmpText = "Conclude with Proposal ".$i;
                                    $aSelProposal[] = $sTmpText;
                                } // for

                                if ($_SESSION['TmpShow'] == 0)
                                {
                                    echo "<SELECT name='ConcludeWithProposal' id='ConcludeWithProposal' onChange=\"javascript:CheckConcludeWithProposal(this.options[this.selectedIndex].value); return true;\">\n";
                                    echo "<OPTION value=0></OPTION>\n";

                                    foreach ($aSelProposal AS $nKey => $sSelProposal)
                                    {
                                        echo "<OPTION value='". $aPricings[($nKey + 1)]['ID'] ."'> ". $sSelProposal ." </OPTION>\n";
                                    } // foreach

                                    echo "</SELECT>";
                                }
                                echo "</TD>\n";
                            }
                            else
                                HtmlMakeLabel("Contract:", "ohne_rahmen text_bold", "", 6);
                        }

                        if ($aContractData[$nDefIdx]['Withdrawn'] != "") // SO hat withdrawn
                        {
                            $bWithdrawn  = false;                   // Withdrawn button nein
                            $bConcludeSO = false;                   // Conclude SO Button nein
                            $bDeclineSO  = false;                   // Decline SO Button nein
                            $sHinweisSo = "Withdrawn by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['Withdrawn']." / ".$aContractData[$nDefIdx]['WithdrawnTime'];
                        }
                        elseif (($sRoleID == CLIENT_BROKER) ||      // Ship Owner
                                ($sRoleID == CLIENT_REEDER))
                        {
                            if ($aContractData[$nDefIdx]['ConcludedBySo'] == "") // SO hat nicht concluded
                            {
                                $bConcludeSO = true;                // Conclude SO Button ja
                                $bWithdrawn  = true;                // Withdrawn button ja
                                $bDeclineSO  = true;                // Decline SO button ja
                            }
                            else
                                $sHinweisSo = "Concluded by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['ConcludedBySo']." / ".$aContractData[$nDefIdx]['ConcludedBySoTime'];

                            if ($aContractData[$nDefIdx]['DeclinedBySo'] != "") // SO hat declined
                            {
                                $bWithdrawn  = false;               // Withdrawn button nein
                                $bConcludeSO = false;               // Conclude SO Button nein
                                $bDeclineSO  = false;               // Decline SO Button nein
                                $sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['DeclinedBySo']." / ".$aContractData[$nDefIdx]['DeclinedBySoTime'];
                            }

                            if ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")  // PMSC hat concluded
                                $sHinweisPmsc = "Concluded by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['ConcludedByPmsc']." / ".$aContractData[$nDefIdx]['ConcludedByPmscTime'];

                            if ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")   // PMSC hat declined
                            {
                                $bWithdrawn  = false;               // Withdrawn button nein
                                $bConcludeSO = false;               // Conclude SO Button nein
                                $bDeclineSO  = false;               // Decline SO Button nein
                                $sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['DeclinedByPmsc']." / ".$aContractData[$nDefIdx]['DeclinedByPmscTime'];
                            }
                        }
                        elseif ($sRoleID == CLIENT_PMSC)            // PMSC
                        {
                            if ($aContractData[$nDefIdx]['ConcludedBySo'] != "")    // SO hat concluded
                            {
                                $bConcludePmsc  = true;             // Conclude PMSC Button ja
                                $bWithdrawn     = false;            // Withdrawn button ja
                                $bDeclinePmsc   = true;             // Decline PMSC button ja
                                $sHinweisSo = "Concluded by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['ConcludedBySo']." / ".$aContractData[$nDefIdx]['ConcludedBySoTime'];
                            }
                            else
                            {
                                $bConcludePmsc  = true;             // Conclude PMSC Button ja
                                $bWithdrawn     = false;            // Withdrawn button ja
                                $bDeclinePmsc   = true;             // Decline PMSC button ja

                                if ($aContractData[$nDefIdx]['DeclinedBySo'] != "") // SO hat Declined
                                {
                                    $bConcludePmsc  = false;        // Conclude PMSC Button nein
                                    $bWithdrawn     = false;        // Withdrawn button ja
                                    $bDeclinePmsc   = false;        // Decline PMSC button nein
                                    $sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['DeclinedBySo']." / ".$aContractData[$nDefIdx]['DeclinedBySoTime'];
                                }
                            }

                            if ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")  // PMSC hat concluded
                            {
                                $bConcludePmsc  = false;            // Conclude PMSC Button ja
                                $bWithdrawn     = false;            // Withdrawn button ja
                                $bDeclinePmsc   = false;            // Decline PMSC button ja
                                $sHinweisPmsc = "Concluded by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['ConcludedByPmsc']." / ".$aContractData[$nDefIdx]['ConcludedByPmscTime'];
                            }
                            elseif ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")   // PMSC hat declined
                            {
                                $bConcludePmsc  = false;            // Conclude PMSC Button ja
                                $bWithdrawn     = false;            // Withdrawn button ja
                                $bDeclinePmsc   = false;            // Decline PMSC button ja
                                $sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['DeclinedByPmsc']." / ".$aContractData[$nDefIdx]['DeclinedByPmscTime'];
                            }
                        }

                        if ($sHinweisSo != "")
                            HtmlMakeLabel($sHinweisSo, "ohne_rahmen text_bold", "", 5); // Label Hinweis So

                        if ($sHinweisPmsc != "")
                        {
                            if ($sHinweisSo == "")
                                HtmlLeerTd(6, "ohne_rahmen");                               // Leeres Feld anzeigen
                            HtmlMakeLabel($sHinweisPmsc, "ohne_rahmen text_bold", "", 5);   // Label Hinweis Pmsc
                        }

                        if ($aBerechtigung[$nBerID]['RW'] == 1)
                        {
                            if ($nList != CONCLUDED_CONTRACTS)
                            {
                                if ($bConcludeSO == true)
                                {
                                    HtmlMakeInputField("ConcludeSoChange", "hidden", "", "0");  // Status Merker
                                    HtmlMakeInputField("Concluded",  "button", "button_border width_80px", "Conclude",  true, "", "", "onclick=\"javascript:ChkLastAction('ConcludeSoChange');ContractConcluded('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"", 2, "class='ohne_rahmen width_100px'");
                                    echo "<script type='text/javascript'> ActivateConcludeButton(true); </script>";
                                }

                                if ($bDeclineSO == true)
                                {
                                    HtmlMakeInputField("DeclinedSoChange", "hidden", "", "0");  // Status Merker
                                    HtmlMakeInputField("Declined",   "button", "button_border width_80px", "Decline",   true, "", "", "onclick=\"javascript:ChkLastAction('DeclinedSoChange');ContractDeclined('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"", 2, "class='ohne_rahmen width_100px'");
                                }

                                if ($bWithdrawn == true)
                                {
                                    HtmlMakeInputField("WithdrawnChange", "hidden", "", "0");   // Status Merker
                                    HtmlMakeInputField("Withdrawn",  "button", "button_border width_80px", "Withdraw", true, "", "", "onclick=\"javascript:ChkLastAction('WithdrawnChange');ContractWithdrawn('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"", 2, "class='ohne_rahmen width_100px'");
                                }

                                if ($bConcludePmsc == true)
                                {
                                    HtmlMakeInputField("ConcludePmscChange", "hidden", "", "0");    // Status Merker
                                    HtmlMakeInputField("Concluded",  "button", "button_border width_80px", "Conclude",  true, "", "", "onclick=\"javascript:ChkLastAction('ConcludePmscChange');ContractConcluded('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'PMSC');\"", 2, "class='ohne_rahmen width_100px'");
                                    if (($nAnzOpenTerms > 0) || ($nCtrStatConcludeBySo == false))
                                        echo "<script type='text/javascript'> ActivateConcludeButton(true); </script>";
                                }

                                if ($bDeclinePmsc == true)
                                {
                                    HtmlMakeInputField("DeclinedPmscChange", "hidden", "", "0");    // Status Merker
                                    HtmlMakeInputField("Declined",   "button", "button_border width_80px", "Decline",   true, "", "", "onclick=\"javascript:ChkLastAction('DeclinedPmscChange');ContractDeclined('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'PMSC');\"", 2, "class='ohne_rahmen width_100px'");
                                }
                            }
                        }
                    }


//---
//- Entsperr Button fuer MRQ
//---
                    if ($sRoleID == "")                             // MRQ
                    {
                        if (($nList == CONCLUDED_CONTRACTS) ||
                            ($aContractData[$nDefIdx]['ConcludedBySo'] != ""))
                        {
                            if ((is_countable($aPricings) ? count($aPricings) : 0) > 0)              // Wenn Pricing vorhanden
                            {
                                foreach ($aPricings AS $nKey => $aPricingEntry)
                                {
                                    if ($aPricingEntry['ID'] == $aContractData[$nDefIdx]['ConcludeWithPricingID'])
                                    {
                                        $nProposalNr = $nKey;
                                        HtmlMakeInputField("ConcludeWithPricingId", "hidden", "", $aPricingEntry['ID']);  // Pricing ID Merker
                                    }
                                } // foreach
                            }

                            if (($nCtrStatWithdrawn == false) &&
                                ($nCtrStatDeclineBySo == false) &&
                                ($nCtrStatDeclideByPmsc == false))
                                echo "<TD colspan='6' class='ohne_rahmen text_bold'>Contract:&nbsp; Concluded with Proposal ". $nProposalNr ." </TD>\n";
                            else
                                echo "<TD colspan='6' class='ohne_rahmen text_bold'>Contract:&nbsp; </TD>\n";
                        }
                        else
                            HtmlMakeLabel("Contract:", "ohne_rahmen text_bold", "", 6);

                        if ($aContractData[$nDefIdx]['Withdrawn'] != "")
                        {
                            $sHinweisSo = "Withdrawn by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['Withdrawn']." / ".$aContractData[$nDefIdx]['WithdrawnTime'];
                            $sReButton  = "rewdr";
                        }
                        else
                        {
                            if ($aContractData[$nDefIdx]['DeclinedBySo'] != "")
                            {
                                $sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['DeclinedBySo']." / ".$aContractData[$nDefIdx]['DeclinedBySoTime'];
                                $sReButton  = "redec";
                            }

                            if ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")
                            {
                                $sHinweisPmsc = "Declined by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['DeclinedByPmsc']." / ".$aContractData[$nDefIdx]['DeclinedByPmscTime'];
                                $sReButton  = "redec";
                            }

                            if ($aContractData[$nDefIdx]['ConcludedBySo'] != "")
                            {
                                $sHinweisSo = "Concluded by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['ConcludedBySo']." / ".$aContractData[$nDefIdx]['ConcludedBySoTime'];
                                $sReButton  = "recon";
                            }

                            if ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")
                            {
                                $sHinweisPmsc = "Concluded by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['ConcludedByPmsc']." / ".$aContractData[$nDefIdx]['ConcludedByPmscTime'];
                                $sReButton  = "recon";
                            }
                        }

                        if ($sHinweisSo != "")
                            HtmlMakeLabel($sHinweisSo, "ohne_rahmen text_bold", "", 5);     // Label Hinweis So

                        if ($sHinweisPmsc != "")
                        {
                            if ($sHinweisSo == "")
                                HtmlLeerTd(3, "ohne_rahmen");                               // Leeres Feld anzeigen
                            HtmlMakeLabel($sHinweisPmsc, "ohne_rahmen text_bold", "", 5);   // Label Hinweis Pmsc
                        }

                        HtmlMakeInputField("ReOpenChange", "hidden", "", "0");              // Status Merker

                        if ((($sHinweisSo != "") || ($sHinweisPmsc != "")) && ($sReButton != ""))
                        {
                            if ((is_countable(ExistFinalInvoice($nCDBID)) ? count(ExistFinalInvoice($nCDBID)) : 0) == 0) // Kein Reopen, wenn Final Invoice existiert
                            {
                                if ($aBerechtigung[$nBerID]['RW'] == 1)
                                    HtmlMakeInputField("ReOpen", "button", "button_border width_80px", "reopen", true, "", "", "onclick=\"javascript:ContractReOpen('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $sReButton ."');\"", 1, "class='ohne_rahmen width_100px'");
                            }
                        }
                        else
                        {
                            if ((($nList == PROPOSED_CONTRACTS) &&  // Proposed Contract
                                ($sMode != "edit")))                // Anzeigemodus (nicht edit)
                            {
                                HtmlMakeInputField("WithdrawnChange", "hidden", "", "0");   // Status Merker
                                HtmlMakeInputField("Withdrawn",  "button", "button_border width_80px", "Withdraw", true, "", "", "onclick=\"javascript:ChkLastAction('WithdrawnChange');ContractWithdrawn('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"", 2, "class='ohne_rahmen width_100px'");
                            }
                        }
                    }

                    HtmlLeerTd(($nAnzTabs - $nColAnz), "ohne_rahmen");  // Leeres TD
                    HtmlTrClose();                                  // TR schliessen
                }

                HtmlSubTableEnd();                                  // Subtable schliessen


//---
//- Invoice
//---
                $nAnzTabs   = 8;
                $sInvTab    = 0;
                $aFInvExist = [];

                HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "TsTab", "", 0, 12);
                HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

                if ($nList == CONCLUDED_CONTRACTS)                  // Nur anzeigen, wenn concluded
                {
                    if ($nCtrStatWithdrawn == false)                // Anzeigen nur, wenn nicht withdrawn
                    {
                        HtmlTrOpen();                               // TR oeffnen

                        $aFInvExist = ExistFinalInvoice($nCDBID);   // Final Invoice IDs aus DB lesen

                        $sTsButtonColor = (is_countable($aFInvExist) ? count($aFInvExist) : 0) == 0 ? "background-color:#FFFF00;" : "background-color:#00FF00;"; // nicht vorhanden = gelb / Vorhanden = gruen
                        HtmlMakeLabel("Invoice:", "ohne_rahmen text_norm", "", 1);  // Label Invoice

                        if ((is_countable($aFInvExist) ? count($aFInvExist) : 0) > 0)
                        {
                            foreach ($aFInvExist AS $aFInvExistEntry)
                            {
                                $sButtonText = $aFInvExistEntry['PartialBillNr'] > 0 ? "Invoice -".$aFInvExistEntry['PartialBillNr'] : "Invoice";
                                $sTsButtonColor = IsFinalInvoiceLocked($aFInvExistEntry['ID']) > 0 ? "background-color:#FA463C;" : "background-color:#00FF00;";     // Button = rot

                                HtmlMakeInputField("Invoice", "button", "button_border width_80px", $sButtonText, true, $sTsButtonColor, "", "onclick=\"javascript:OpenInvoice('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $aTmpArg['Back2Report'] ."', '". $aFInvExistEntry['ID'] ."');\"", 1, "class='ohne_rahmen width_100px'");
                                $nInvTab += 2;
                            } // foreach
                        }
                        else
                        {
                            HtmlMakeInputField("Invoice", "button", "button_border width_80px", "Invoice", true, $sTsButtonColor, "", "onclick=\"javascript:OpenInvoice('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $aTmpArg['Back2Report'] ."', '". $aFInvExistEntry['ID'] ."');\"", 1, "class='ohne_rahmen width_100px'");
                            $nInvTab += 2;
                        }

                        if ((is_countable($aFInvExist) ? count($aFInvExist) : 0) > 0)
                        {
                            HtmlMakeInputField("AddInvoice", "button", "button_border width_80px", "Add Invoice", true, "", "", "onclick=\"javascript:OpenInvoice('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $aTmpArg['Back2Report'] ."', '0', 'add');\"", 1, "class='ohne_rahmen width_100px'");
                            $nInvTab++;
                        }

                        HtmlLeerTd(($nAnzTabs - $nInvTab), "ohne_rahmen");  // Leere Felder anzeigen
                        HtmlTrClose();
                    }
                }

                HtmlSubTableEnd();                                  // Subtable schliessen

            } // if TMP_CONTRACTS
        } // if $nCtrWithoutPmsc


//---
//- Textboxen fuer Communication - Ausgabe Notice History
//---
        $nAnzTabs = 8;
        $sSaveContractText = "";                                    // Default Text leer

        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "RemTab", "", 0, 12);
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

        if (($nList != NEW_VOYAGE) &&                               // Bei neuen
            ($nList != TMP_CONTRACTS))                              //  und Temp gibt es noch kein History
        {
            $aNoticeHistory = GetNoticeHistory($nCDBID, "DESC");    // Notice History Text aus DB lesen

            if ((is_countable($aNoticeHistory) ? count($aNoticeHistory) : 0) > 0)                         // Nur wenn History gefunden
            {
                foreach ($aNoticeHistory AS $aNoticeHistorEntry)
                {
                    $sSaveContractText .= $aNoticeHistorEntry['NoticeText'];    // Texte zum String verketten
                } // foreach
            }

            HtmlTrOpen();
            HtmlMakeLabel("Remarks History:", "ohne_rahmen norm_text");     // Label Notice History
            echo "<TD class='ohne_rahmen' colspan=". ($nAnzTabs - 1) .">\n";
            echo "<textarea class='background_inactive' name='contract_notice_hist' id='contract_notice_hist' readonly cols='150' rows='4' wrap='soft' onDblClick=\"javascript:ShowComplRemHistory('". $nCDBID ."');\">". $sSaveContractText ."</textarea>\n";
            echo "</TD>\n";
            HtmlTrClose();
        }


//---
//- Ausgabe Notice
//---
        HtmlTrOpen();
        if (($sReadOnly == false) ||                                    // Readonly OFF
            (($sMode == "edit") && ($sRoleID == CLIENT_PMSC)) ||        // oder PMSC
            (($sMode == "edit") && ($nList == CONTRACTED_VOYAGES)) ||   // oder Contracted
            (($sMode == "edit_concluded")))                             // oder edit_concluded
            $sNurLesen = "";                                            // Schreibschutz OFF
        else
            $sNurLesen = "class='background_inactive' readonly";        // Schreibschutz ON

        if (($sMode == "edit") || ($nList == NEW_VOYAGE))
            $sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

        if ($nList == NEW_VOYAGE)                                       // Auto Insert Text Template
            $sContractText = GetTextTemplateText($nReederID, $nWestafrica, $nIndianOcean);  // Auto Texte einfuegen

        if ($nList == TMP_CONTRACTS)                                    // Temp Kontrakt
            $sContractText = $aContractData[$nDefIdx]['NoticeText'];    // Texte einfuegen

        HtmlMakeLabel("Remarks:", "ohne_rahmen norm_text");             // Label Notice History
        HtmlMakeInputField("NoticeChange", "hidden", "", "0");          // Status Merker
        echo "<TD class='ohne_rahmen' colspan=". ($nAnzTabs - 2) .">\n";
        echo "<textarea ". $sTabindex++ ." name='contract_notice' id='contract_notice' ". $sNurLesen." cols='150' rows='4' wrap='soft' onChange=\"javascript:ChkLastAction('NoticeChange');\">". $sContractText ."</textarea>\n";

        if (($nList == NEW_VOYAGE) ||
            (($nList == PROPOSED_CONTRACTS) &&
            ($sMode == "edit")))
        {
            HtmlMakeInputField("TextTemplates", "button", "button_border", "View text templates", true, "", "", "onclick=\"javascript:ViewTextTemplates('". $nMenuID ."', '". $nList ."', '". $nReederID ."', '". $nWestafrica ."', '". $nIndianOcean ."');\"", 1, "class='ohne_rahmen'");
        }
        else
            HtmlLeerTd(1, "ohne_rahmen");                           // Leeres Feld anzeigen

        echo "</TD>\n";
        HtmlTrClose();

        HtmlSubTableEnd();                                          // Subtable schliessen
    }
    else                                                            // Contract Cancelation
    {
        ContractCancelation($aContractData, $aPmscPortData, $nMenuID, $nList, $nCDBID, $sCoId); // Contract Cancel
    }
} // ContractsOut()


//---------------------------------------------------------------------------
//- Name        :   CancelFilter                                            -
//- Descript    :   HTML Selectionsbox (DropDown) CancelFilter              -
//- Args        :   (int)    $nList         - Listenart                     -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (int)    $nCancelFilter - Filter                        -
//- Ret-Values  :   keine (void)                                            -
//- created     :   22.05.2013 - B. Fischer                                 -
//- changes     :    9.07.2013 - B. Fischer                                 -
//-                     - Leere ReederID auf 0 setzen (default)             -
//-                 16.06.2014 - B. Fischer                                 -
//-                     - Filter geaendert                                  -
//---------------------------------------------------------------------------

function CancelFilter($nList, $nMenuID, $nCancelFilter, $nReederID)
{
    $nReederID == "" ? $nReederID = 0 : "";

    if ($nList == DECLINED_CONTRACTS)                               // Filter nur in Declined Contracts
    {
        $aFilter = ["declined by Ship Manager", "declined by PMSC", "withdrawn by Ship Manager", "all"];
        echo "<TD class='norm_text ohne_rahmen' colspan='2'> View:\n";
        echo "<SELECT name='cf' id='cf'>\n";
        foreach ($aFilter AS $nKey => $sEntry)
        {
            $nKey == $nCancelFilter ? $sFilter = "selected" : $sFilter = "";
            echo "<OPTION value='". $nKey ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
        } // foreach
        echo "</SELECT>";
        echo "</TD>\n";
    }
} // CancelFilter()


//---------------------------------------------------------------------------
//- Name        :   CheckContractData                                       -
//- Descript    :   Einlesen der Daten aus POST                             -
//-                     Ueberpruefen der Daten auf Mandatory (Pflichtfeld)  -
//-                     Dann uebernehmen der Daten in $aContractData fuer   -
//-                     ContractsSave()                                     -
//- Args        :   (array)  $aPostData     - (Referenz) POST Daten         -
//-                 (array)  $aContractData - (Referenz) Contractdaten Array-
//- Ret-Values  :   (array)  $aMsg          - Fehlermessage                 -
//- created     :   21.11.2012 - B. Fischer                                 -
//- change      :   27.12.2012 - B. Fischer                                 -
//-                     - RoleID zugefuegt                                  -
//-                 14.01.2013 - B. Fischer                                 -
//-                     - Atd1 in ActFreeboard geaendert                    -
//-                     - Atd2 in ActSpeed geaendert                        -
//-                     - Atd3 in ActInformation geaendert                  -
//-                     - Atd4 - 8 rausgenommen                             -
//-                 15.01.2013 - B. Fischer                                 -
//-                     - Boarding/DropOff Date/Time ueberpruefen           -
//-                  1.07.2013 - B. Fischer                                 -
//-                     - Timedifferenz mit Beruecksichtigung auf Zeit-     -
//-                         verschiebung pruefen                            -
//-                 10.07.2013 - B. Fischer                                 -
//-                     - InsertContractLastAction(NoticeChange) eingebunden-
//-                 12.07.2013 - B. Fischer                                 -
//-                     - sDate72, sTime72, sDate48, sTime48,               -
//-                             sDate24 + sTime24 zugefuegt                 -
//-                     - InsertContractLastAction(StatementChange) eingeb. -
//-                 15.07.2013 - B. Fischer                                 -
//-                     - InsertContractLastAction(ViaPortApxChange) eingeb.-
//-                 24.07.2013 - B. Fischer                                 -
//-                     - InsertContractLastAction(StatementLockSo) +       -
//-                         InsertContractLastAction(StatementLockPmsc)     -
//-                             zugefuegt                                   -
//-                 11.10.2013 - B. Fischer                                 -
//-                     - GetGmtTimeDiff() auskommentiert. Zeiten werden    -
//-                         nicht mehr berechnet, sondern in GMT erfasst    -
//-                 13.11.2013 - B. Fischer                                 -
//-                     - MrqTermsId2 + MrqTermsId3 zugefuegt               -
//-                 27.01.2014 - B. Fischer                                 -
//-                     - Natiaonality Captain, Officers, Crew zugefuegt    -
//-                     - $sBmp4YesNo zugefuegt                             -
//-                 17.02.2014 - B. Fischer                                 -
//-                     - PuIClub, PuIFrom, PuIUntil zugefuegt              -
//-                 17.03.2014 - B. Fischer                                 -
//-                     - $sFaYesNo zugefuegt                               -
//-                 31.03.2014 - B. Fischer                                 -
//-                     - Date120 + Time120 + Date96 + Time96 zugefuegt     -
//-                 19.08.2014 - B. Fischer                                 -
//-                     - Charterer zugefuegt                               -
//-                 25.09.2014 - B. Fischer                                 -
//-                     - $OperationsSo + sOperationsPmsc zugefuegt         -
//-                 19.12.2014 - B. Fischer                                 -
//-                     - Fehlerhinweis, wenn kein PMSC selektiert          -
//-                 23.01.2015 - B. Fischer                                 -
//-                     - Ueberpruefen der PMSC Auswahl zugefuegt, dafuer   -
//-                         Pruefung der Region entfernt                    -
//-                  3.03.2014 - B. Fischer                                 -
//-                     - ActFreeboard + ActSpeed kein Pflichtfeld mehr     -
//-                 15.07.2015 - B. Fischer                                 -
//-                     - IntRefNo zugefuegt                                -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - nCharterID zugefuegt                              -
//-                 27.11.2017 - B. Fischer                                 -
//-                     - GuardconBox3ID + GuardconBox3Typ zugefuegt        -
//-                 25.01.2018 - B. Fischer                                 -
//-                     - aPostData['CtrWithoutPmsc'] abfrage eingebunden   -
//-                 27.06.2019 - B. Fischer                                 -
//-                     - aPostData['Westafrica'] + aPostData['IndianOcean']-
//-                                 zugefuegt                               -
//---------------------------------------------------------------------------

function CheckContractData(&$aPostData, &$aContractData)
{
    //DebugArray($aPostData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE); // Debugausgabe des Arrays
    $aMsg = [];                                                // Msg leer vorbelegen

    $nContractId                                        = SecureInput($aPostData['cDbId']);
    $aContractData['RoleID']['Value']                   = SecureInput($aPostData['RoleID']);
    $aContractData['RoleID']['Mandatory']               = 0;
    $aContractData['RoleID']['Name']                    = "Role ID";

    $aContractData['PortOrigin']['Value']               = SecureInput($aPostData['PortOrigin']);
    $aContractData['PortOrigin']['Mandatory']           = 0;
    $aContractData['PortOrigin']['Name']                = "Port Origin";
    $aContractData['PortDestination']['Value']          = SecureInput($aPostData['PortDestination']);
    $aContractData['PortDestination']['Mandatory']      = 0;
    $aContractData['PortDestination']['Name']           = "Port Destination";

    if ($aPostData['CtrWithoutPmsc'] == 0)              // Wenn mit PMSC
    {
        $aContractData['Charterer']['Value']            = SecureInput($aPostData['Charterer']);
        $aContractData['Charterer']['Mandatory']        = 0;
        $aContractData['Charterer']['Name']             = "Charterer";
        $aContractData['ChartererID']['Value']          = SecureInput(sqlPrepareNumber($aPostData['ChartererID'], "0"));
        $aContractData['ChartererID']['Mandatory']      = 0;
        $aContractData['ChartererID']['Name']           = "Charterer";
    }
    else                                                // Ohne PMSC + Abrechnung
    {
        $aContractData['Charterer']['Value']            = "";
        $aContractData['Charterer']['Mandatory']        = 0;
        $aContractData['Charterer']['Name']             = "Charterer";
        $aContractData['ChartererID']['Value']          = 0;
        $aContractData['ChartererID']['Mandatory']      = 0;
        $aContractData['ChartererID']['Name']           = "Charterer";
    }

    $aContractData['GuardconBox3ID']['Value']           = SecureInput($aPostData['GuardconBox3ID']);
    $aContractData['GuardconBox3ID']['Mandatory']       = 0;
    $aContractData['GuardconBox3ID']['Name']            = "GuardconBox3ID";
    $aContractData['GuardconBox3Typ']['Value']          = SecureInput($aPostData['GuardconBox3Typ']);
    $aContractData['GuardconBox3Typ']['Mandatory']      = 0;
    $aContractData['GuardconBox3Typ']['Name']           = "GuardconBox3Typ";
    $aContractData['IntRefNo']['Value']                 = SecureInput($aPostData['IntRefNo']);
    $aContractData['IntRefNo']['Mandatory']             = 0;
    $aContractData['IntRefNo']['Name']                  = "Internal Reference No";
    $aContractData['OperationsSo']['Value']             = SecureInput($aPostData['OperationsSo']);
    $aContractData['OperationsSo']['Mandatory']         = 0;
    $aContractData['OperationsSo']['Name']              = "Operations Shipmanager";
    $aContractData['OperationsSoId']['Value']           = SecureInput($aPostData['OperationsSoId']);
    $aContractData['OperationsSoId']['Mandatory']       = 0;
    $aContractData['OperationsSoId']['Name']            = "Operations ID Shipmanager";
    $aContractData['OperationsPmsc']['Value']           = SecureInput($aPostData['OperationsPmsc']);
    $aContractData['OperationsPmsc']['Mandatory']       = 0;
    $aContractData['OperationsPmsc']['Name']            = "Operations PMSC";
    $aContractData['VesselInContract']['Value']         = SecureInput($aPostData['VesselInContract']);
    $aContractData['VesselInContract']['Mandatory']     = 1;
    $aContractData['VesselInContract']['Name']          = "My Ship";
    $aContractData['IMO']['Value']                      = SecureInput($aPostData['IMO']);
    $aContractData['IMO']['Mandatory']                  = 1;
    $aContractData['IMO']['Name']                       = "IMO";
    $aContractData['YearBuild']['Value']                = SecureInput($aPostData['YearBuild']);
    $aContractData['YearBuild']['Mandatory']            = 1;
    $aContractData['YearBuild']['Name']                 = "Ship build. Pls create My Ship base data.";
    $aContractData['VesselType']['Value']               = SecureInput($aPostData['VesselType']);
    $aContractData['VesselType']['Mandatory']           = 1;
    $aContractData['VesselType']['Name']                = "Ship Type. Pls create My Ship base data.";
    $aContractData['VesselLength']['Value']             = SecureInput($aPostData['VesselLength']);
    $aContractData['VesselLength']['Mandatory']         = 1;
    $aContractData['VesselLength']['Name']              = "Ship length. Pls create My Ship base data.";
    $aContractData['VesselWidth']['Value']              = SecureInput($aPostData['VesselWidth']);
    $aContractData['VesselWidth']['Mandatory']          = 1;
    $aContractData['VesselWidth']['Name']               = "Ship width. Pls create My Ship base data.";
    $aContractData['VesselFlag']['Value']               = SecureInput($aPostData['FlagId']);
    $aContractData['VesselFlag']['Mandatory']           = 0;
    $aContractData['VesselFlag']['Name']                = "Ship Flag. Pls create My Ship data.";
    $aContractData['PuIClub']['Value']                  = SecureInput($aPostData['PuIClub']);
    $aContractData['PuIClub']['Mandatory']              = 0;
    $aContractData['PuIClub']['Name']                   = "P&I Club";
    $aContractData['PuIFrom']['Value']                  = SecureInput($aPostData['PuIFrom']);
    $aContractData['PuIFrom']['Mandatory']              = 0;
    $aContractData['PuIFrom']['Name']                   = "P&I From";
    $aContractData['PuIUntil']['Value']                 = SecureInput($aPostData['PuIUntil']);
    $aContractData['PuIUntil']['Mandatory']             = 0;
    $aContractData['PuIUntil']['Name']                  = "P&I Until";
    $aContractData['BoardingPoint']['Value']            = SecureInput($aPostData['BoardingPoint']);
    $aContractData['BoardingPoint']['Mandatory']        = 1;
    $aContractData['BoardingPoint']['Name']             = "Embarkation Point";
    $aContractData['BoardingEta']['Value']              = SecureInput($aPostData['BoardingEta']);
    $aContractData['BoardingEta']['Mandatory']          = 1;
    $aContractData['BoardingEta']['Name']               = "Embarkation ETA";

    if ($aPostData['CtrWithoutPmsc'] == 0)              // Wenn mit PMSC
    {
        $aContractData['BoardingTime']['Value']         = SecureInput($aPostData['BoardingTime']);
        $aContractData['BoardingTime']['Mandatory']     = 1;
        $aContractData['BoardingTime']['Name']          = "Embarkation Time";
    }
    else                                                // Ohne PMSC + Abrechnung
    {
        $aContractData['BoardingTime']['Value']         = "00:00";
        $aContractData['BoardingTime']['Mandatory']     = 0;
        $aContractData['BoardingTime']['Name']          = "Embarkation Time";
    }

    $aContractData['DropOffPoint']['Value']             = SecureInput($aPostData['DropOffPoint']);
    $aContractData['DropOffPoint']['Mandatory']         = 1;
    $aContractData['DropOffPoint']['Name']              = "Disembarkation Point";
    $aContractData['DropOffEta']['Value']               = SecureInput($aPostData['DropOffEta']);
    $aContractData['DropOffEta']['Mandatory']           = 1;
    $aContractData['DropOffEta']['Name']                = "Disembarkation Eta";

    if ($aPostData['CtrWithoutPmsc'] == 0)              // Wenn mit PMSC
    {
        $aContractData['DropOffTime']['Value']          = SecureInput($aPostData['DropOffTime']);
        $aContractData['DropOffTime']['Mandatory']      = 1;
        $aContractData['DropOffTime']['Name']           = "Disembarkation Time";
    }
    else                                                // Ohne PMSC + Abrechnung
    {
        $aContractData['DropOffTime']['Value']          = "00:00";
        $aContractData['DropOffTime']['Mandatory']      = 0;
        $aContractData['DropOffTime']['Name']           = "Disembarkation Time";
    }

    if ($aPostData['CtrWithoutPmsc'] == 0)              // Wenn mit PMSC
    {
        $aContractData['UseCondition']['Value']         = SecureInput($aPostData['UseCondition']);
        $aContractData['UseCondition']['Mandatory']     = 1;
        $aContractData['UseCondition']['Name']          = "UseCondition";
    }
    else                                                // Ohne PMSC + Abrechnung
    {
        $aContractData['UseCondition']['Value']         = 0;
        $aContractData['UseCondition']['Mandatory']     = 0;
        $aContractData['UseCondition']['Name']          = "UseCondition";
    }

    $aContractData['ActFreeboard']['Value']             = SecureInput($aPostData['ActFreeboard']);
    $aContractData['ActFreeboard']['Mandatory']         = 0;
    $aContractData['ActFreeboard']['Name']              = "Actual Freeboard";
    $aContractData['ActSpeed']['Value']                 = SecureInput($aPostData['ActSpeed']);
    $aContractData['ActSpeed']['Mandatory']             = 0;
    $aContractData['ActSpeed']['Name']                  = "Add actual speed";
    $aContractData['NatCaptain']['Value']               = SecureInput($aPostData['NatCaptain']);
    $aContractData['NatCaptain']['Mandatory']           = 0;
    $aContractData['NatCaptain']['Name']                = "Add nationality captain";
    $aContractData['NatOfficers']['Value']              = SecureInput($aPostData['NatOfficers']);
    $aContractData['NatOfficers']['Mandatory']          = 0;
    $aContractData['NatOfficers']['Name']               = "Add nationality officers";
    $aContractData['NatCrew']['Value']                  = SecureInput($aPostData['NatCrew']);
    $aContractData['NatCrew']['Mandatory']              = 0;
    $aContractData['NatCrew']['Name']                   = "Add nationality crew";
    $aContractData['Bmp4YesNo']['Value']                = SecureInput($aPostData['Bmp4YesNo']);
    $aContractData['Bmp4YesNo']['Mandatory']            = 1;
    $aContractData['Bmp4YesNo']['Name']                 = "BMP 4 Yes / No";

    if ($aPostData['CtrWithoutPmsc'] == 0)              // Wenn mit PMSC
    {
        $aContractData['FaYesNo']['Value']              = SecureInput($aPostData['FaYesNo']);
        $aContractData['FaYesNo']['Mandatory']          = 1;
        $aContractData['FaYesNo']['Name']               = "Fire arms Yes / No";
    }
    else                                                // Ohne PMSC + Abrechnung
    {
        $aContractData['FaYesNo']['Value']              = 0;
        $aContractData['FaYesNo']['Mandatory']          = 0;
        $aContractData['FaYesNo']['Name']               = "Fire arms Yes / No";
    }

    $aContractData['ActInformation']['Value']           = SecureInput($aPostData['ActInformation']);
    $aContractData['ActInformation']['Mandatory']       = 0;
    $aContractData['ActInformation']['Name']            = "Add Travel Data";

    $aContractData['Date120']['Value']                  = SecureInput($aPostData['Date120']);
    $aContractData['Date120']['Mandatory']              = 0;
    $aContractData['Date120']['Name']                   = "Approxe Date 120 hours";
    $aContractData['Time120']['Value']                  = SecureInput($aPostData['Time120']);
    $aContractData['Time120']['Mandatory']              = 0;
    $aContractData['Time120']['Name']                   = "Approxe Time 120 hours";
    $aContractData['Date96']['Value']                   = SecureInput($aPostData['Date96']);
    $aContractData['Date96']['Mandatory']               = 0;
    $aContractData['Date96']['Name']                    = "Approxe Date 96 hours";
    $aContractData['Time96']['Value']                   = SecureInput($aPostData['Time96']);
    $aContractData['Time96']['Mandatory']               = 0;
    $aContractData['Time96']['Name']                    = "Approxe Time 96 hours";
    $aContractData['Date72']['Value']                   = SecureInput($aPostData['Date72']);
    $aContractData['Date72']['Mandatory']               = 0;
    $aContractData['Date72']['Name']                    = "Approxe Date 72 hours";
    $aContractData['Time72']['Value']                   = SecureInput($aPostData['Time72']);
    $aContractData['Time72']['Mandatory']               = 0;
    $aContractData['Time72']['Name']                    = "Approxe Time 72 hours";
    $aContractData['Date48']['Value']                   = SecureInput($aPostData['Date48']);
    $aContractData['Date48']['Mandatory']               = 0;
    $aContractData['Date48']['Name']                    = "Approxe Date 48 hours";
    $aContractData['Time48']['Value']                   = SecureInput($aPostData['Time48']);
    $aContractData['Time48']['Mandatory']               = 0;
    $aContractData['Time48']['Name']                    = "Approxe Time 48 hours";
    $aContractData['Date24']['Value']                   = SecureInput($aPostData['Date24']);
    $aContractData['Date24']['Mandatory']               = 0;
    $aContractData['Date24']['Name']                    = "Approxe Date 24 hours";
    $aContractData['Time24']['Value']                   = SecureInput($aPostData['Time24']);
    $aContractData['Time24']['Mandatory']               = 0;
    $aContractData['Time24']['Name']                    = "Approxe Time 24 hours";

    $aContractData['contract_notice']['Value']          = SecureInput($aPostData['contract_notice']);
    $aContractData['contract_notice']['Mandatory']      = 0;
    $aContractData['contract_notice']['Name']           = "Notice";

    $aContractData['Westafrica']['Value']           = SecureInput($aPostData['Westafrica']);
    $aContractData['Westafrica']['Mandatory']       = 0;
    $aContractData['Westafrica']['Name']            = "Westafrica";
    $aContractData['IndianOcean']['Value']          = SecureInput($aPostData['IndianOcean']);
    $aContractData['IndianOcean']['Mandatory']      = 0;
    $aContractData['IndianOcean']['Name']           = "IndianOcean";

    foreach ($aContractData AS $nKey => $aContractEntry)
    {
        if ((($aContractEntry['Mandatory'] == 1) && ($aContractEntry['Value'] == "")) ||
             (($nKey == "Region") && ($aContractEntry['Mandatory'] == 1) && ($aContractEntry['Value'] == "0")))
        {
            $aMsg['Err'] = "Missing: ".$aContractEntry['Name'];
            break;
        }
    } // foreach()

    $bFlagstateRegNeeded = FlagStateRegNeeded(SecureInput($aPostData['FlagId']));

    if ($aPostData['CtrWithoutPmsc'] == 0)
    {
        if (isset($aPostData['PmscId']) && $aPostData['PmscId'] != "")
        {
//          ProtocN("Contracts: aPostData['PmscId']", $aPostData['PmscId'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }
        else
            $aMsg['Err'] = "No PMSC selected!";
    }
    else                                                            // Ohne PMSC + Abrechnung
    {
        if (!isset($aPostData['PmscId']))                           // Wenn kein Array existiert,
            $aPostData['PmscId'][0] = 0;                            // Leeres PMSC Array anlegen
    }

    if (SecureInput($aPostData['li']) != NEW_VOYAGE)
    {
        SecureInput($aPostData['NoticeChange'] == "1")          ? InsertContractLastAction($nContractId, "Contract Notice Changed")                  : "";
        SecureInput($aPostData['ViaPortApxChange'] == "1")      ? InsertContractLastAction($nContractId, "Via Port Aprrox. ETA Changed")             : "";
    }

    return $aMsg;
} // CheckContractData()


//---------------------------------------------------------------------------
//- Name        :   CheckTermsByCompanyId                                   -
//- Descript    :   Ermitteln der Terms anhand der Company ID               -
//- Args        :   (int) $nCompanyId   - Company ID                        -
//-                 (int) $nWaIoRegion  - Westafrika/IndianOcean Region     -
//- Ret-Values  :   (array)  $aTerms    - Terms Datenarray                  -
//- created     :    3.02.2015 - B. Fischer                                 -
//- change      :    3.07.2019 - B. Fischer                                 -
//-                     - $nWaIoRegion zugefuegt                            -
//---------------------------------------------------------------------------

function CheckTermsByCompanyId($nCompanyId, $nWaIoRegion)
{
    $sButton = $nWaIoRegion == WESTAFRICA ? " AND ContractButtonID = 4 " : "";

    $sSql = "   SELECT      ct.ID
                            , ct.filename
                            , ct.path
                            , ct.ButtonText AS  ButtonText
                            , ContractButtonID
                            , DATE_FORMAT(ct.validfrom, '%d.%m.%Y')     AS  datefrom
                FROM        client_terms                                AS  ct
                LEFT JOIN   lov_clients                                 AS  lc  ON lc.ID = ct.fk_client
                WHERE       ct.fk_client = ". $nCompanyId ."
                            ". $sButton ."
                            AND ct.category = ". FILEKAT_TERMS ."
                            AND ct.approved IS NOT NULL
                            AND ct.validfrom <= CURRENT_TIMESTAMP
                            AND ct.ActiveFrom <= CURRENT_TIMESTAMP
                ORDER BY    ct.ID DESC
            ;";
    // ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aTerms = $db->GetDBAssoc($sSql);
    unset($db);

    return $aTerms;
} // CheckTermsByCompanyId()


//---------------------------------------------------------------------------
//- Name        :   ConcludeContract                                        -
//- Descript    :   Contract annehmen                                       -
//- Args        :   (int)    $nCwdId        - Contract DB ID                -
//-                 (string) $sWho          - User                          -
//-                 (int)    $nPricingId    - Pricing (Proposal) ID         -
//-                 (string) $sCoId         - Contract ID                   -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (int)    $nList         - Listen art                    -
//- Ret-Values  :   (string) $sMsg          - Message bei Fehler            -
//- created     :   17.01.2013 - B. Fischer                                 -
//- change      :   29.04.2013 - B. Fischer                                 -
//-                     - Wenn SO Concluded, werden alle anderen Contracte  -
//-                         mit SameContr ID auf withdrawn gesetzt          -
//-                          SetzeContractsMitSameContrIdWithdrawn() eingeb.-
//-                  5.07.2013 - B. Fischer                                 -
//-                     - $sProposalText zugefuegt                          -
//-                 13.08.2013 - B. Fischer                                 -
//-                     - CopyPricingToInvoiceProvisional() eingebunden     -
//-                             Pricing Daten -> Invoice, wenn PMSC + SO    -
//-                             concluded haben                             -
//-                 18.10.2013 - B. Fischer                                 -
//-                     - $sCoId, $sRoleID, $nList  zugefuegt               -
//-                     - SendContractInfoMail() bei Prov.Invoice eingebund.-
//-                  9.12.2013 - B. Fischer                                 -
//-                     - InsertContractLastAction beim Erzeugen der        -
//-                         Provisional Invoice                             -
//-                 24.06.2014 - B. Fischer                                 -
//-                     - Terms in Pricing aendern Terms im Contract, wenn  -
//-                         unterschiedlich.  $sTermsAdd zugefuegt          -
//-                 14.10.2014 - B. Fischer                                 -
//-                     - InsertContractNotice() eingebunden                -
//-                 20.11.2014 - B. Fischer                                 -
//-                     - ContractInfoMail in SO eingebunden                -
//-                 27.04.2015 - B. Fischer                                 -
//-                     - GetProvInvoiceAmount() eingebunden                -
//-                         Keine Info wenn Prov.Invoice = 0                -
//-                  7.07.2015 - B. Fischer                                 -
//-                     - SendEmailAlert() eingebunden                      -
//-                 28.07.2015 - B. Fischer                                 -
//-                     - CopyPricingToInvoiceProvisional() entfernt. Keine -
//-                         Provisional Invoice mehr                        -
//---------------------------------------------------------------------------

function ConcludeContract($nCwdId, $sWho, $nPricingId, $sCoId, $sRoleID, $nList)
{
    $sNoticeText = null;
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    global $bEmailAUS;                                              // Globaler Schalter fuer eMail versand

    $nDefIdx    = 1;                                                // Default Index
    $sMsg       = "";                                               // Messagestring
    $sTermsAdd  = "";
    //protoc("ConcludeContract - sWho", $sWho, DEBUG_LOGFILE);

    if ($bSqlExecAUS == true)
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

    if ($sWho == "SO")
    {
        $sStateText     = "ConcludedBySo ";
        $sByText        = "BySo";
        $sProposalText  = ",ConcludeWithPricingID = ".$nPricingId;

        $aPricingTerms  = GetPricingTerms($nPricingId);
        //DebugArray($aPricingTerms, "ConcludeContract - aPricingTerms");

        $aContractTerms = GetUsedContractTerms($nCwdId);
        //DebugArray($aContractTerms, "ConcludeContract - aContractTerms");

        //$sMsg = SendContractInfoMail('ContractInfo', $nCwdId, $sCoId, $sRoleID, $nList);
        if ($bEmailAUS == false)                                    // eMail aktiviert
        {
            $sMsg = SendEmailAlert(5, $nCwdId, "", "", __FUNCTION__, __LINE__); // Concluded by SM
        }

        if (($aPricingTerms[$nDefIdx]['TermsCondition'] != $aContractTerms[$nDefIdx]['UseCondition']) &&    // Terms geaendert?
            ($aPricingTerms[$nDefIdx]['TermsChanged'] == "1"))
        {
            $sTermsAdd = "  , UseCondition  = ". $aPricingTerms[$nDefIdx]['TermsCondition'] ."
                            , MrqTermsID1   = ". $aPricingTerms[$nDefIdx]['TermsId1'] ."
                            , MrqTermsID2   = ". $aPricingTerms[$nDefIdx]['TermsId2'] ."
                            , MrqTermsID3   = ". $aPricingTerms[$nDefIdx]['TermsId3'] ."
                        ";
        }
    }
    elseif ($sWho == "PMSC")
    {
        $sStateText     = "ConcludedByPmsc ";
        $sByText        = "ByPmsc";
        $sProposalText  = "";

        if ($bEmailAUS == false)                                    // eMail aktiviert
            $sMsg = SendEmailAlert(6, $nCwdId, "", "", __FUNCTION__, __LINE__); // Concluded by PMSC
    }
    else
        return "No User defined by saving conclude state!";

    //ProtocN("Contracts: sMsg", $sMsg, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($sMsg == "")
    {
        $sSqlContract = "   UPDATE  Contracts
                            SET     ". $sStateText ."   = CURRENT_TIMESTAMP,
                                    ". $sByText ."      = '". $_SESSION['whoiswho'] ."'
                                    ". $sProposalText ."
                                    ". $sTermsAdd ."
                            WHERE   ID = ". $nCwdId ."
                        ;";

        //ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSqlContract);
            unset($db);

            if ($aDbResult == false)
            {
                ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "Contracts: Problems occurred when saving <br>";
            }

            if ($sWho == "SO")                                          // Wenn Shipowner Contracted
            {
                ProtocN("Contracts: SetzeContractsMitSameContrIdWithdrawn 1 nCwdId", $nCwdId, false, __FUNCTION__, __LINE__, "test.log");
                SetzeContractsMitSameContrIdWithdrawn($nCwdId, $sWho);  // alle anderen Contracts zurueckziehen
            }
        }
        else
        {
            ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            if ($sWho == "SO")                                          // Wenn Shipowner Contracted
            {
                ProtocN("Contracts: SetzeContractsMitSameContrIdWithdrawn 2 nCwdId", $nCwdId, false, __FUNCTION__, __LINE__, "test.log");
                SetzeContractsMitSameContrIdWithdrawn($nCwdId, $sWho);  // alle anderen Contracts zurueckziehen
            }
        }
    }

    if ($sMsg == "")
    {
        if ($sWho == "SO")
            $sNoticeText = "Concluded by ". $_SESSION['whoiswho'] .".";
        elseif ($sWho == "PMSC")
            $sNoticeText = "Concluded by ". $_SESSION['whoiswho'] .".";

        InsertContractNotice($nCwdId, $sNoticeText);
    }

    return $sMsg;
} // ConcludeContract()


//---------------------------------------------------------------------------
//- Name        :   ContractCancelation                                     -
//- Descript    :   Contract Cancelation Ablauf                             -
//- Args        :   (array)  $aPmscPortData     - PMSC Daten                -
//-                 (array)  $aContractData     - Contract Daten            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   29.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ContractCancelation($aContractData, $aPmscPortData, $nMenuId, $nList, $nContractRefId, $sCoId)
{
    $sAcceptCostYesNo = null;
    $sAcceptCostYesChecked = null;
    $sAcceptCostNoChecked = null;
    global $nPostCurrency;

    $nDefIdx                = 1;
    $nAnzTabs               = 10;
    $sCausePmscYesChecked   = "";
    $sCausePmscNoChecked    = "";

    isset($_POST['CausePmscYesNo']) && $_POST['CausePmscYesNo'] != "" ? $sCausePmscYesNo    = SecureInput($_POST['CausePmscYesNo']) : $sCausePmscYesNo = "";

    DebugArray($aContractData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);   // Debugausgabe des Arrays

    $aPricingData = GetPricingDetails($aContractData[$nDefIdx]['ID'], $aContractData[$nDefIdx]['ConcludeWithPricingID']);
    DebugArray($aPricingData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPricingData", DEBUG_LOGFILE); // Debugausgabe des Arrays

    HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "CancelBlock", "", 0, 10);
    HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");
    HtmlTrOpen();                                                   // TR Oeffnen
    HtmlMakeLabel("Cancelation", "ohne_rahmen text_titel", "text-align:left;", $nAnzTabs);  // Label Cancelation
    HtmlTrClose();                                                  // TR Schliessen

    $nMobiliSum = $aPricingData[$nDefIdx]['MobiliSum'];             // Mobilisation Kosten
    $nTeamSum   = $aPricingData[$nDefIdx]['SecTeamSum'];            // Security Team Kosten
    $nGesKosten = $nMobiliSum + $nTeamSum;                          // Gesamt Kosten


//---
//- Zeit bis Embarkation ermitteln / anzeigen
//---
    $aCancelTimeDiff = CalculateTimeDiff($aPmscPortData[$nDefIdx]['BoardingEta'], $aPmscPortData[$nDefIdx]['BoardingTime'], date('d.m.Y'), date('H:i'));
    $nStd = abs($aCancelTimeDiff['Std']);                           // Stunden
    $nMin = abs($aCancelTimeDiff['Min']);                           // Minuten
    //printf("aCancelTimeDiff['Std']=(%s), aCancelTimeDiff['Min']=(%s), nStd=(%s)<br><br>\n", $aCancelTimeDiff['Std'], $aCancelTimeDiff['Min'], $nStd);

    HtmlTrOpen();                                                   // TR Oeffnen
    HtmlMakeLabel("Time until embarkation:", "ohne_rahmen text_norm", "text-align:left;", 2);
    HtmlMakeLabel(sprintf("%02d", $nStd).":".sprintf("%02d", $nMin), "ohne_rahmen text_norm", "text-align:left;", 1);   // Label Cancelation
    HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");                     // Leere Tabs
    HtmlTrClose();                                                  // TR Schliessen

    $nStd += ($nMin / 60);                                          // Std + Min addieren


//---
//- Kosten ermitteln / anzeigen
//---
    HtmlTrOpen();                                                   // TR Oeffnen

    if ($nStd > 72)                                                 // Ohne Kosten, weil > 72 Std
    {
        //protoc("kostenlos weil Std > 72. Std", $nStd);
        HtmlMakeLabel("without cost", "ohne_rahmen text_norm", "text-align:left;", 2);
    }
    elseif (($nStd > 48) && ($nStd <= 72))                          // 10%, weil > 48 und <= 72 Std
    {
        //protoc("10% Kosten weil Std < 72 aber > 48. Std", $nStd);
        $nKosten = myNumberFormat(sprintf("%1.2f", ($nGesKosten / 100) * 10), $nPostCurrency);
        HtmlMakeLabel("cancelation cost USD:", "ohne_rahmen text_norm", "text-align:left;", 2);
        HtmlMakeLabel($nKosten, "ohne_rahmen text_norm", "text-align:left;", 1);
    }
    elseif (($nStd > 24) && ($nStd <= 48))                          // 30%, weil > 24 und <= 48 Std
    {
        //protoc("30% Kosten weil Std < 72 aber > 48. Std", $nStd);
        $nKosten = myNumberFormat(sprintf("%1.2f", ($nGesKosten / 100) * 30), $nPostCurrency);
        HtmlMakeLabel("cancelation cost USD:", "ohne_rahmen text_norm", "text-align:left;", 2);
        HtmlMakeLabel($nKosten, "ohne_rahmen text_norm", "text-align:left;", 1);
            }
    elseif ($nStd <= 24)                                            // 50%, weil <= 24 Std
    {
        //protoc("50% Kosten weil Std < 72 aber > 48. Std", $nStd);
        $nKosten = myNumberFormat(sprintf("%1.2f", ($nGesKosten / 100) * 50), $nPostCurrency);
        HtmlMakeLabel("cancelation cost USD:", "ohne_rahmen text_norm", "text-align:left;", 2);
        HtmlMakeLabel($nKosten, "ohne_rahmen text_norm", "text-align:left;", 1);
    }

    HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");                     // Leere Tabs
    HtmlTrClose();                                                  // TR Schliessen

    HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);                 // Leerzeile


//---
//- Abfragen
//---
    HtmlTrOpen();                                                   // TR Oeffnen
    HtmlMakeLabel("Do you cancel due to delay of more than 24 hour caused by PMSC?", "ohne_rahmen text_norm", "text-align:left;", 3);
    $sCausePmscYesNo == 'Yes'   ? $sCausePmscYesChecked = " checked='checked' " : "";
    $sCausePmscYesNo == 'No'    ? $sCausePmscNoChecked = " checked='checked' "  : "";
    HtmlMakeInputField("CausePmscYesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "", $sCausePmscYesChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
    HtmlMakeInputField("CausePmscYesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sCausePmscNoChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
    HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");                     // Leere Tabs
    HtmlTrClose();                                                  // TR Schliessen

    if ($sCausePmscYesChecked != "")
    {
        HtmlTrOpen();                                               // TR Oeffnen
        HtmlMakeLabel("Do you accept these cost?", "ohne_rahmen text_norm", "text-align:left;", 3);
        $sAcceptCostYesNo == 'Yes'  ? $sAcceptCostYesChecked = " checked='checked' " : "";
        $sAcceptCostYesNo == 'No'   ? $sAcceptCostNoChecked = " checked='checked' " : "";
        HtmlMakeInputField("AcceptCostYesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "", $sAcceptCostYesChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
        HtmlMakeInputField("AcceptCostYesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sAcceptCostNoChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
        HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");                 // Leere Tabs
        HtmlTrClose();                                              // TR Schliessen
    }

    HtmlSubTableEnd();
} // ContractCancelation()


//---------------------------------------------------------------------------
//- Name        :   ContractsSave                                           -
//- Descript    :   Speichern der erfassten Contract Daten                  -
//- Args        :   (array)  $aPostData     - POST Daten                    -
//-                 (array)  $aGetData      - GET Daten                     -
//-                 (array)  $aUserData     - UserDaten                     -
//-                 (string) $sCoId         - Contract ID                   -
//-                 (int)    $nList         - List                          -
//- Ret-Values  :   (string) $sMsg          - Fehlermessage                 -
//- created     :   30.11.2012 - B. Fischer                                 -
//- change      :   11.12.2012 - B. Fischer                                 -
//-                     - $sVoyageEnd rausgenommen                          -
//-                     - $sBoardingEta zugefuegt                           -
//-                     - $sDropOffEta zugefuegt                            -
//-                 19.12.2012 - B. Fischer                                 -
//-                     - MrqTermsId1, OwnerBrokerTermsId + PmscTermsId neu -
//-                     - ViaPort Eta + Etd speichern zugefuegt             -
//-                     - Additional Travel Data  'Atd1 - 8' zugefuegt      -
//-                 20.12.2012 - B. Fischer                                 -
//-                     - Speichern der Dialogtexte eingebunden             -
//-                 21.12.2012 - B. Fischer                                 -
//-                     - Einlesen der Daten aus POST erfolgt im            -
//-                         CheckContractData(). Save liest die Daten dann  -
//-                         aus $aContractData                              -
//-                     - $aContractData zugefuegt                          -
//-                     - CheckContractData() eingebunden                   -
//-                 27.12.2012 - B. Fischer                                 -
//-                     - $nSCNo        zugefuegt                           -
//-                     - $aUserData    zugefuegt                           -
//-                     - GetLfdContractNoByCompanyId() eingebunden         -
//-                     - CreateContractID()            eingebunden         -
//-                 14.01.2013 - B. Fischer                                 -
//-                     - Atd1 in ActFreeboard geaendert                    -
//-                     - Atd2 in ActSpeed geaendert                        -
//-                     - Atd3 in ActInformation geaendert                  -
//-                 19.04.2013 - B. Fischer                                 -
//-                     - Speichern der Contract Statements zugefuegt       -
//-                  3.06.2013 - B. Fischer                                 -
//-                     - $sStateCaptStandByHours +$sStatePmscStandByHours  -
//-                             zugefuegt                                   -
//-                  4.06.2013 - B. Fischer                                 -
//-                     - $sStateCaptStandByDate + $sStateCaptStandByTime + -
//-                          $sStatePmscStandByDate + $sStatePmscStandByTime-
//-                             zugefuegt                                   -
//-                     - $sStateCaptHours -> $sStateCaptOnBoardHours  +    -
//-                          $sStatePmscHours -> $sStatePmscOnBoardHours    -
//-                             geaendert                                   -
//-                 10.07.2013 - B. Fischer                                 -
//-                     - InsertContractLastAction()    zugefuegt           -
//-                 12.07.2013 - B. Fischer                                 -
//-                     - $sDate72, $sTime72, $sDate48, $sTime48,           -
//-                             $sDate24 + $sTime24 zugefuegt               -
//-                 15.07.2013 - B. Fischer                                 -
//-                     - $sSave24 zugefuegt                                -
//-                     - $sViaApxEta zugefuegt                             -
//-                 24.07.2013 - B. Fischer                                 -
//-                     - StatementLockSo + StatementLockPmsc zugefuegt     -
//-                 25.07.2013 - B. Fischer                                 -
//-                     - SO + PMSC Standby + Board Zeiten berechnen        -
//-                 13.11.2013 - B. Fischer                                 -
//-                     - $sMrqTermsId2 + $sMrqTermsId3 zugefuegt           -
//-                 14.11.2013 - B. Fischer                                 -
//-                     - Contract Notice wird in eine eigene DB Table      -
//-                         ContractNotice geschrieben.                     -
//-                 26.11.2013 - B. Fischer                                 -
//-                     - $sUseCondition zugefuegt. Eigene Terms fuer       -
//-                         MRQ, Shipowner, Pmsc                            -
//-                 27.01.2014 - B. Fischer                                 -
//-                     - Natiaonality Captain, Officers, Crew zugefuegt    -
//-                     - $sBmp4YesNo zugefuegt                             -
//-                 17.02.2014 - B. Fischer                                 -
//-                     - $sPuIClub, $sPuIFrom, $sPuIUntil zugefuegt        -
//-                 17.03.2014 - B. Fischer                                 -
//-                     - $sFaYesNo zugefuegt                               -
//-                 31.03.2014 - B. Fischer                                 -
//-                     - $sDate120, $sTime120, $sDate95, $sTime96,         -
//-                             zugefuegt                                   -
//-                 19.08.2014 - B. Fischer                                 -
//-                     - Charterer zugefuegt                               -
//-                 25.09.2014 - B. Fischer                                 -
//-                     - $OperationsSo + sOperationsPmsc zugefuegt         -
//-                  6.10.2014 - B. Fischer                                 -
//-                     - Contract Boarding Dropoff aendern zugefuegt       -
//-                 23.01.2015 - B. Fischer                                 -
//-                     - Speichern auf neue PMSC Auswahl angepasst         -
//-                  5.03.2015 - B. Fischer                                 -
//-                     - $nUrgent zugefuegt                                -
//-                  8.07.2015 - B. Fischer                                 -
//-                     - SendEmailAlert() eingebunden                      -
//-                 15.07.2015 - B. Fischer                                 -
//-                     - $sIntRefNo zugefuegt                              -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - nChartererID zugefuegt                            -
//-                  8.12.2015 - B. Fischer                                 -
//-                     - $sOperationsSo wird erst beim Propose mit dem     -
//-                         Login Namen belegt                              -
//-                  9.12.2015 - B. Fischer                                 -
//-                     - $sOperationsSoId zugefuegt                        -
//-                 26.07.2017 - B. Fischer                                 -
//-                     - SendEmailAlert(15   eingebunden (Rem Text an MRQ) -
//-                  6.10.2017 - B. Fischer                                 -
//-                     - SendEmailAlert(15   deaktiviert, alle bekommen    -
//-                         jetzt den Remark Text                           -
//-                 25.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc eingebunden                      -
//-                  4.10.2018 - B. Fischer                                 -
//-                     - MSSqlRealEscapeString fuer Boarding-/DropOffPoint -
//-                 24.01.2019 - B. Fischer                                 -
//-                     - Datensatz aendern ohne speichern der User ID      -
//-                 17.04.2019 - B. Fischer                                 -
//-                     - $sNoticeText Erweitert mit Company Name           -
//-                 27.06.2019 - B. Fischer                                 -
//-                     - Speichern Westafrica + IndianOcean mit Term 4     -
//-                             eingebunden                                 -
//---------------------------------------------------------------------------

function ContractsSave($aPostData, $aGetData, $aUserData, $sCoId, $nList)
{
    $nContractId = null;
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    global $bEmailAUS;                                              // eMail aktiviert
    global $aUseContract;                                           // Condition Array

    $aContractData          = [];                              // Contract Daten array
    $aMsg                   = [];                              // Message array
    $nDeb                   = false;                                // Debug
    $bSendNewContractAlert  = false;                                // neuer Kontrakt -> eMail
    $bSendEtaUpdateAlert    = false;                                // Eta Update -> eMail
    $nDefIdx                = 1;                                    // default Index
    $sMsg                   = "";                                   // Messagestring

    if ($bSqlExecAUS == true)
    {
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        DebugArray($aPostData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData");  // Debugausgabe des Arrays
    }

    if ($nList == TMP_CONTRACTS)                                    // Daten kommen aus Temp Kontrakt
        $nCoId = 0;


//---
//- Laufende Nr ermitteln
//---
    $nSCNo = GetLastSCNoFromContracts();                            // letzte Same Contract No (SCNo) ermitteln
    $nSCNo++;                                                       // Eine Nr erhoehen

    $nLfdNr = GetLfdContractNoByCompanyId($_SESSION['compid']);     // Lfd Contract No dieses Contracterstellers

    if ($bSqlExecAUS == true)
        printf("%s - %s - Contracts: nSCNo=(%s), nLfdNr=(%s)<br>\n", __FUNCTION__, __LINE__, $nSCNo, $nLfdNr);


//---
//- Einlesen und ueberpruefen der POST Daten
//---
    $aCheckMsg = CheckContractData($aPostData, $aContractData);
    if ($aCheckMsg['Err'] != "")
    {
        $aMsg['Err'] = $aCheckMsg['Err'];
        return $aMsg;
    }

    $sRoleId                = $aContractData['RoleID']['Value'];
    $sPortOrigin            = $aContractData['PortOrigin']['Value'];
    $sPortDestination       = $aContractData['PortDestination']['Value'];
    $sCharterer             = MSSqlRealEscapeString($aContractData['Charterer']['Value']);
    $nChartererID           = $aContractData['ChartererID']['Value'];
    $nGuardconBox3ID        = $aContractData['GuardconBox3ID']['Value'];
    $nGuardconBox3Typ       = $aContractData['GuardconBox3Typ']['Value'];
    $sIntRefNo              = MSSqlRealEscapeString($aContractData['IntRefNo']['Value']);
    $sOperationsSo          = MSSqlRealEscapeString($aContractData['OperationsSo']['Value']);
    $sOperationsSoId        = $aContractData['OperationsSoId']['Value'];
    $sOperationsPmsc        = MSSqlRealEscapeString($aContractData['OperationsPmsc']['Value']);
    $sVesselInContract      = $aContractData['VesselInContract']['Value'];
    $sIMO                   = $aContractData['IMO']['Value'];
    $sYearBuild             = $aContractData['YearBuild']['Value'];
    $sVesselType            = $aContractData['VesselType']['Value'];
    $sVesselLength          = $aContractData['VesselLength']['Value'];
    $sVesselWidth           = $aContractData['VesselWidth']['Value'];
    $nVesselFlag            = $aContractData['VesselFlag']['Value'];
    $sPuIClub               = $aContractData['PuIClub']['Value'];
    $sPuIFrom               = $aContractData['PuIFrom']['Value'];
    $sPuIUntil              = $aContractData['PuIUntil']['Value'];
    $sBoardingPoint         = MSSqlRealEscapeString($aContractData['BoardingPoint']['Value']);
    $sBoardingEta           = $aContractData['BoardingEta']['Value'];
    $sBoardingTime          = $aContractData['BoardingTime']['Value'];
    $sDropOffPoint          = MSSqlRealEscapeString($aContractData['DropOffPoint']['Value']);
    $sDropOffEta            = $aContractData['DropOffEta']['Value'];
    $sDropOffTime           = $aContractData['DropOffTime']['Value'];
    $sUseCondition          = $aContractData['UseCondition']['Value'];
    $nActFreeboard          = $aContractData['ActFreeboard']['Value'];
    $sActSpeed              = $aContractData['ActSpeed']['Value'];
    $sNatCaptain            = $aContractData['NatCaptain']['Value'];
    $sNatOfficers           = $aContractData['NatOfficers']['Value'];
    $sNatCrew               = $aContractData['NatCrew']['Value'];
    $sBmp4YesNo             = $aContractData['Bmp4YesNo']['Value'];
    $sFaYesNo               = $aContractData['FaYesNo']['Value'];
    $sActInformation        = MSSqlRealEscapeString($aContractData['ActInformation']['Value']);
    $sDate120               = $aContractData['Date120']['Value'];
    $sTime120               = $aContractData['Time120']['Value'];
    $sDate96                = $aContractData['Date96']['Value'];
    $sTime96                = $aContractData['Time96']['Value'];
    $sDate72                = $aContractData['Date72']['Value'];
    $sTime72                = $aContractData['Time72']['Value'];
    $sDate48                = $aContractData['Date48']['Value'];
    $sTime48                = $aContractData['Time48']['Value'];
    $sDate24                = $aContractData['Date24']['Value'];
    $sTime24                = $aContractData['Time24']['Value'];
    $sNoticeText            = $aContractData['contract_notice']['Value'];

    $sBmp4YesNo == 'Yes' ? $sBmp4YesNo  = 1 : $sBmp4YesNo   = 0;
    $sFaYesNo   == 'Yes' ? $sFaYesNo    = 1 : $sFaYesNo     = 0;

    isset($aPostData['Urgent']) ? $nUrgent = 1 : $nUrgent = 0;
    $nGuardconBox3ID = $nGuardconBox3Typ < 2 ? 0 : $nGuardconBox3ID;

    $nCtrWithoutPmsc = SecureInput(sqlPrepareNumber($aPostData['CtrWithoutPmsc'], "0"));
    $nWestafrica     = SecureInput(sqlPrepareNumber($aPostData['Westafrica'], "0"));
    $nIndianOcean    = SecureInput(sqlPrepareNumber($aPostData['IndianOcean'], "0"));
    $nWaIoRegion     = $nWestafrica == 1 ? WESTAFRICA : ($nIndianOcean == 1 ? INDIANOCEAN : 0);


//---
//- Text (Kommunikation) aufbereiten
//---
    $sNoticeText        = ltrim($sNoticeText);                      // Blanks entfernen
    $sNoticeText        = MSSqlRealEscapeString($sNoticeText);      // Sonderzeichen entfernen
    $sNoticeCompanyName = GetCompanyNameById(GetCompanyIdByUserId($_SESSION['myid']));
    $sNoticeCompanyName = $sNoticeCompanyName == "" ? "MRQ" : $sNoticeCompanyName;  //  oder MRQ wenn keine Company

    if ($sNoticeText != "")                                         // Wenn neuer Text vorhanden
    {
        $sNoticeText = $sNoticeText . "\n\n";
        $sMe         = $_SESSION['whoiswho'];
        $sNoticeText = date('d.m.Y H:i:s') . " - ". $sNoticeCompanyName ." - ". $sMe .": ".$sNoticeText;
    }
    $sNoticeText        = MSSqlRealEscapeString($sNoticeText);      // Sonderzeichen entfernen


//---
//- Fuer jeden PMSC einen einzelnen Contract
//---
    $sPmscDbId = SecureInput($aPostData['PmscDbId']);
    //DebugArray($aPostData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData");    // Debugausgabe des Arrays

    foreach ($aPostData['PmscId'] AS $nPdKey => $aPmscEntry)
    {

        if ($nCtrWithoutPmsc == 0)                                  // Mit PMSC
        {
            if ($aPmscEntry == "")                                  // Keine ID ?
                continue;                                           // uebergehen

            $sPmscName  = MSSqlRealEscapeString(GetPmscNameById($aPmscEntry));
            $sPmscId    = $aPmscEntry;
        }
        else                                                        // Ohne PMSC + Abrechnung
        {
            $sPmscName  = "";
            $sPmscId    = 0;
        }

        $nLfdNr++;
        $sContractID = CreateContractID($sIMO, $sRoleId, $aUserData[$nDefIdx]['ClientLfdNr'], $nLfdNr);

        if ($bSqlExecAUS == true)
            printf("%s - %s - Contracts: sContractID=(%s)<br>\n", __FUNCTION__, __LINE__, $sContractID);


        //$aTerms = GetTermsByCompanyId($sPmscId);

        if ((($sTime120 != "") && (strlen((string) $sTime120) < 8)) ||
            (($sTime96 != "") && (strlen((string) $sTime96) < 8)) ||
            (($sTime72 != "") && (strlen((string) $sTime72) < 8)) ||
            (($sTime48 != "") && (strlen((string) $sTime48) < 8)) ||
            (($sTime24 != "") && (strlen((string) $sTime24) < 8)))           // ETA geaendert
            $bSendEtaUpdateAlert = true;                            // Alert Flag setzen

        strpos((string) $sBoardingTime, '.') == 2 ? $sBoardingTime[2] = ':' : '';
        strpos((string) $sDropOffTime, '.')  == 2 ? $sDropOffTime[2]  = ':' : '';
        strpos((string) $sTime120, '.')  == 2 ? $sTime120[2]  = ':' : '';
        strpos((string) $sTime96, '.')   == 2 ? $sTime96[2]   = ':' : '';
        strpos((string) $sTime72, '.')   == 2 ? $sTime72[2]   = ':' : '';
        strpos((string) $sTime48, '.')   == 2 ? $sTime48[2]   = ':' : '';
        strpos((string) $sTime24, '.')   == 2 ? $sTime24[2]   = ':' : '';


//---
//- Terms festlegen
//---
        $sMrqTermsId1 = 0;
        $sMrqTermsId2 = 0;
        $sMrqTermsId3 = 0;
        $sPmscTermsId = 0;

        if (SecureInput($aPostData['cDbId']) != "")
            $nContractRefId = SecureInput($aPostData['cDbId']);
        else
            $nContractRefId = 0;

        $nTermCompany = GetTermCompany($aUseContract, $sUseCondition, $aPostData, $sPmscId, $nContractRefId);   // Company Terms ermitteln

        if ($nWaIoRegion == INDIANOCEAN)                            // Terms fuer Indian Ocean
        {
            for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)
            {
                $aTerms = GetTermsByCompanyId($nTermCompany, $nTermNr); // Terms ermitteln
                //DebugArray($aTerms, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms 2", DEBUG_LOGFILE); // Debugausgabe des Arrays

                if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                             // Button anzeigen, wenn Term vorhanden
                {
                    if ($aTerms[$nDefIdx]['ButtonText'] != "")      // Nur wenn Button Text vorhanden
                    {
                        //ProtocN("Contracts: ButtonText", $aTerms[$nDefIdx]['ButtonText'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        $sTmpTerm = "sMrqTermsId".$nTermNr;         // Variable erzeugen
                        //ProtocN("Contracts: sTmpTerm", $sTmpTerm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        ${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];       // Wert in Variable speichern
                    }
                }
            } // for

            //ProtocN("Contracts: sMrqTermsId1", $sMrqTermsId1, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            //ProtocN("Contracts: sMrqTermsId2", $sMrqTermsId2, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            //ProtocN("Contracts: sMrqTermsId3", $sMrqTermsId3, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }
        else                                                    // Terms West Afrika
        {
            $aTerms = GetTermsByCompanyId($nTermCompany, 4);    // Terms ermitteln
            //DebugArray($aTerms, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms", DEBUG_LOGFILE);   // Debugausgabe des Arrays

            if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                             // Button anzeigen, wenn Term vorhanden
            {
                if ($aTerms[$nDefIdx]['ButtonText'] != "")      // Nur wenn Button Text vorhanden
                {
                    //ProtocN("Contracts: ButtonText", $aTerms[$nDefIdx]['ButtonText'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $sTmpTerm = "sPmscTermsId";                 // Variable erzeugen
                    //ProtocN("Contracts: sTmpTerm", $sTmpTerm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    ${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];       // Wert in Variable speichern
                }
            }

            $sPmscTermsId = $sPmscTermsId == 0 ? "null" : $sPmscTermsId;       // Null, wenn keine ID vorhanden
        }

        $aUserDetails = GetUserDetailsByUserId($_SESSION['myid']);
        //DebugArray($aUserDetails, "ContractDetailsFunctions - ". __FUNCTION__ ." - ". __LINE__ ." - aUserDetails", DEBUG_LOGFILE);    // Debugausgabe des Arrays
        if (trim($sOperationsSo) == "")                             // Kein Operations SO vorhanden
        {
            $sOperationsSo   = $aUserDetails[$nDefIdx]['UserName']; // Operation So eintragen
            $sOperationsSoId = $aUserDetails[$nDefIdx]['UserID'];   // Operation So ID eintragen
        }
        $sOperationsSoId == "" ? $sOperationsSoId = $aUserDetails[$nDefIdx]['UserID'] : "";


//---
//- Transaction Start
//---
        $sSqlContractStart = "START TRANSACTION;";

        if ($nDeb == true)
            ProtocN("Contracts: (Begin Transaction) sSqlContractStart", $sSqlContractStart, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSqlContractStart);
            unset($db);

            if ($aDbResult == false)
            {
                ProtocN("Contracts: Problems occurred when Execute", $sSqlContractStart, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "Contracts: Problems occurred when Execute<br>";
            }
        }
        else
            ProtocN("Contracts: (Begin Transaction) sSqlContractStart", $sSqlContractStart, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


        if (($nList != TMP_CONTRACTS) &&                            // Nicht aus Temp Kontrakt
            (SecureInput($aPostData['cDbId']) != ""))               // + DB Id vorhanden = Update
        {


//---
//- Datensatz aendern
//---
            (($sDate24 != "") && ($sTime24 != ""))  ? $sSave24 = ", Save24 = CURRENT_TIMESTAMP"                 : $sSave24 = "";

            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                $nCDbId = $aPostData['cDbId'];
                $nContractId = $nCDbId;                             // Contract Ref ID merken

                $sSqlContract = "   UPDATE  Contracts
                                    SET     IMO                 =   ". $sIMO ."
                                            , VesselName        =   '". $sVesselInContract ."'
                                            , FlagID            =   ". $nVesselFlag ."
                                            , PortOrigin        =   '". $sPortOrigin ."'
                                            , PortDestination   =   '". $sPortDestination ."'
                                            , Charterer         =   '". $sCharterer ."'
                                            , ChartererID       =   '". $nChartererID ."'
                                            , GuardconBox3ID    =   ". $nGuardconBox3ID ."
                                            , GuardconBox3Typ   =   ". $nGuardconBox3Typ ."
                                            , IntRefNo          =   '". $sIntRefNo ."'
                                            , OperationsSo      =   '". $sOperationsSo ."'
                                            , OperationsSoID    =   ". $sOperationsSoId ."
                                            , OperationsPmsc    =   '". $sOperationsPmsc ."'
                                            , fk_pmsc           =   ". $sPmscId ."
                                            , ActFreeboard      =   '". $nActFreeboard ."'
                                            , ActSpeed          =   '". $sActSpeed ."'
                                            , NatCaptain        =   '". $sNatCaptain ."'
                                            , NatOfficers       =   '". $sNatOfficers ."'
                                            , NatCrew           =   '". $sNatCrew ."'
                                            , Bmp4YesNo         =   ". $sBmp4YesNo ."
                                            , FaYesNo           =   ". $sFaYesNo ."
                                            , ActInformation    =   '". $sActInformation ."'
                                            , UseCondition      =   ". $sUseCondition ."
                                            , MrqTermsId1       =   ". $sMrqTermsId1 ."
                                            , MrqTermsId2       =   ". $sMrqTermsId2 ."
                                            , MrqTermsId3       =   ". $sMrqTermsId3 ."
                                            , PmscTermsId       =   ". $sPmscTermsId ."
                                            , DateTime120       =   ". sqlPrepareDate($sDate120, $sTime120) ."
                                            , DateTime96        =   ". sqlPrepareDate($sDate96, $sTime96) ."
                                            , DateTime72        =   ". sqlPrepareDate($sDate72, $sTime72) ."
                                            , DateTime48        =   ". sqlPrepareDate($sDate48, $sTime48) ."
                                            , DateTime24        =   ". sqlPrepareDate($sDate24, $sTime24) ."
                                            ". $sSave24 ."
                                        /*  , UserID            =   ". $_SESSION['myid'] ." */
                                            , CtrWithoutPmsc    =   ". $nCtrWithoutPmsc ."
                                            , Westafrica        =   ". $nWestafrica ."
                                            , IndianOcean       =   ". $nIndianOcean ."
                                    WHERE   ID = ". $nCDbId ."
                        ;";

                if ($nDeb == true)
                    ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false)
                {
                    $db         = new db();
                    $aDbResult  = $db->execute($sSqlContract);
                    unset($db);

                    if ($aDbResult == false)
                    {
                        ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
                        $sMsg .= "Contracts: Problems occurred when saving <br>";
                    }
                }
                else
                    ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }


//---
//- Contract Boarding Dropoff aendern
//---
            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                $sSqlBoardingDropOff = "    UPDATE  ContractBoardingDropoff
                                            SET     DropOffPoint  = '". $sDropOffPoint ."'
                                            WHERE   ContractRefID = ". $nCDbId ."
                    ;";

                if ($nDeb == true)
                    ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false)
                {
                    $db         = new db();
                    $aDbResult  = $db->execute($sSqlBoardingDropOff);
                    unset($db);

                    if ($aDbResult == false)
                    {
                        ProtocN("Contracts: Problems occurred when saving", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, "Err.log");
                        $sMsg .= "Contracts: Problems occurred when saving <br>";
                    }
                }
                else
                    ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }


//---
//- Contract Notice aendern
//---
            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                if ($sNoticeText != "")
                {
                    $sSqlNotice = "INSERT INTO ContractNotice
                                                    (
                                                        ContractRefID
                                                        , NoticeDate
                                                        , NoticeUserID
                                                        , NoticeText
                                                    )
                                                VALUES
                                                    (
                                                        ". $nCDbId ."
                                                        , CURRENT_TIMESTAMP
                                                        , ". $_SESSION['myid'] ."
                                                        , '". $sNoticeText ."'
                                                    )
                                ;";

                    if ($nDeb == true)
                        ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)
                    {
                        $db         = new db();
                        $aDbResult  = $db->execute($sSqlNotice);
                        unset($db);

                        if ($aDbResult == false)
                        {
                            ProtocN("Contracts: Problems occurred when saving", $sSqlNotice, false, __FUNCTION__, __LINE__, "Err.log");
                            $sMsg .= "Contracts: Problems occurred when saving <br>";
                        }
                        else
                        {
                            if ($bEmailAUS == false)                                    // eMail aktiviert
                            {
                                $aAddArgs = [];                                    // Argumentenarray anlegen
                                $aAddArgs['RemText']    = $sNoticeText;                 // Remark Text
                                SendEmailAlert(4,  $nCDbId, "", $sRoleId, __FUNCTION__, __LINE__, $aAddArgs);   // New Remark
                            }
                        }
                    }
                    else
                        ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                }
            }


//---
//- Contract Via Ports aendern
//---
            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                //DebugArray($aPostData['ViaPort'], "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData['ViaPort']");  // Debugausgabe des Arrays
                //ProtocN("Contracts: count(aPostData['ViaPort'])", count($aPostData['ViaPort']), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ((is_countable($aPostData['ViaPort']) ? count($aPostData['ViaPort']) : 0) > 0)
                {
                    foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
                    {
                        $sViaPort   = SecureInput($aPostData['ViaPort'][$nViaKey]);
                        $sViaEta    = sqlPrepareDate(SecureInput($aPostData['ViaPortEta'][$nViaKey]));
                        $sViaEtd    = sqlPrepareDate(SecureInput($aPostData['ViaPortEtd'][$nViaKey]));

                        $sSqlViaPorts = "   UPDATE  ContractViaPorts
                                            SET       Port   = '". $sViaPort ."'
                                                    , Eta    = ". $sViaEta ."
                                                    , Etd    = ". $sViaEtd ."
                                            WHERE   ContractRefID = ". $nCDbId ."
                                                    AND ViaLfdNr = ". $nViaKey ."
                            ;";

                        if ($nDeb == true)
                            ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                        if ($bSqlExecAUS == false)
                        {
                            $db         = new db();
                            $aDbResult  = $db->execute($sSqlViaPorts);
                            unset($db);

                            if ($aDbResult == false)
                            {
                                ProtocN("Contracts: Problems occurred when saving", $sSqlViaPorts, false, __FUNCTION__, __LINE__, "Err.log");
                                $sMsg .= "Contracts: Problems occurred when saving <br>";
                            }
                        }
                        else
                            ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    } // foreach
                }
            }
        }
        else                                                        // Keine DB ID vorhanden - Insert
        {
//---
//- Neuen Contract anlegen
//---
            $sSave24Text                 = "";
            $sSave24Value                = "";

            $sOperationsPmsc = MSSqlRealEscapeString(GetOperationsByClientId($sPmscId));

            if (($sDate24 != "") && ($sTime24 != ""))
            {
                $sSave24Text  = ", Save24 ";
                $sSave24Value = ", CURRENT_TIMESTAMP ";
            }

            if ($nCtrWithoutPmsc == 1)                              // Contract ohne PMSC + Abrechnung
            {
                $sField =   "   , ConcludedByPmsc
                                , ConcludedBySo
                                , ByPmsc
                                , BySo
                            ";
                $sValue =   "   , CURRENT_TIMESTAMP
                                , CURRENT_TIMESTAMP
                                , NULL
                                , '". $_SESSION['whoiswho'] ."'
                            ";
            }
            else                                                    // Contract mit PMSC
            {
                $sField = "";
                $sValue = "";
            }

            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                $sSqlContract = "   INSERT INTO Contracts
                                            (
                                                ContractID
                                                , SCNo
                                                , IMO
                                                , VesselName
                                                , FlagID
                                                , PortOrigin
                                                , PortDestination
                                                , Charterer
                                                , ChartererID
                                                , GuardconBox3ID
                                                , GuardconBox3Typ
                                                , IntRefNo
                                                , OperationsSo
                                                , OperationsSoID
                                                , OperationsPmsc
                                                , CompanyID
                                                , fk_pmsc
                                                , PuIClub
                                                , PuIFrom
                                                , PuIUntil
                                                , ActFreeboard
                                                , ActSpeed
                                                , NatCaptain
                                                , NatOfficers
                                                , NatCrew
                                                , Bmp4YesNo
                                                , FaYesNo
                                                , ActInformation
                                                , UseCondition
                                                , DateTime120
                                                , DateTime96
                                                , DateTime72
                                                , DateTime48
                                                , DateTime24
                                                ". $sSave24Text ."
                                                , UserID
                                                , DateCreate
                                                , Proposed
                                                , MrqTermsId1
                                                , MrqTermsId2
                                                , MrqTermsId3
                                                , PmscTermsId
                                                , Urgent
                                                , CtrWithoutPmsc
                                                , Westafrica
                                                , IndianOcean
                                                ". $sField ."
                                            )
                                        VALUES
                                            (
                                                '". $sContractID ."'
                                                , '". $nSCNo ."'
                                                , ". $sIMO ."
                                                , '". $sVesselInContract ."'
                                                , ". $nVesselFlag ."
                                                , '". $sPortOrigin ."'
                                                , '". $sPortDestination ."'
                                                , '". $sCharterer ."'
                                                , '". $nChartererID ."'
                                                , ". $nGuardconBox3ID ."
                                                , ". $nGuardconBox3Typ ."
                                                , '". $sIntRefNo ."'
                                                , '". $sOperationsSo ."'
                                                , ". $sOperationsSoId ."
                                                , '". $sOperationsPmsc ."'
                                                , ". $_SESSION['compid'] ."
                                                , ". $sPmscId   ."
                                                , '". $sPuIClub ."'
                                                , ". sqlPrepareDate($sPuIFrom) ."
                                                , ". sqlPrepareDate($sPuIUntil) ."
                                                , '". $nActFreeboard ."'
                                                , '". $sActSpeed ."'
                                                , '". $sNatCaptain ."'
                                                , '". $sNatOfficers ."'
                                                , '". $sNatCrew ."'
                                                , ". $sBmp4YesNo ."
                                                , ". $sFaYesNo ."
                                                , '". $sActInformation ."'
                                                , ". $sUseCondition ."
                                                , ". sqlPrepareDate($sDate120, $sTime120) ."
                                                , ". sqlPrepareDate($sDate96, $sTime96) ."
                                                , ". sqlPrepareDate($sDate72, $sTime72) ."
                                                , ". sqlPrepareDate($sDate48, $sTime48) ."
                                                , ". sqlPrepareDate($sDate24, $sTime24) ."
                                                ". $sSave24Value ."
                                                , ". $_SESSION['myid'] ."
                                                , CURRENT_TIMESTAMP
                                                , CURRENT_TIMESTAMP
                                                , ". $sMrqTermsId1 ."
                                                , ". $sMrqTermsId2 ."
                                                , ". $sMrqTermsId3 ."
                                                , ". $sPmscTermsId ."
                                                , ". $nUrgent ."
                                                , ". $nCtrWithoutPmsc ."
                                                , ". $nWestafrica ."
                                                , ". $nIndianOcean ."
                                                ". $sValue ."
                                            )
                    ;";

                if ($nDeb == true)
                    ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false)
                {
                    $db             = new db();
                    $aDbResult      = $db->execute($sSqlContract);
                    $nNewContractID = $db->insert_id();
                    unset($db);

                    if ($aDbResult == false)
                    {
                        ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
                        $sMsg .= "Contracts: Problems occurred when saving <br>";
                    }

                    if ($nNewContractID == "")
                    {
                        ProtocN("Contracts: No Insert Id 'nNewContractID'", $nNewContractID, false, __FUNCTION__, __LINE__, "Err.log");
                        $sMsg .= "Contracts: No Insert Id 'nNewContractID'<br>";
                    }
                    else
                        $nContractId = $nNewContractID;
                }
                else
                    ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }


//---
//- Contract Notice anlegen
//---
            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                if ($sNoticeText != "")
                {
                    $sSqlNotice = "INSERT INTO ContractNotice
                                                    (
                                                        ContractRefID
                                                        , NoticeDate
                                                        , NoticeUserID
                                                        , NoticeText
                                                    )
                                                VALUES
                                                    (
                                                        ". $nNewContractID ."
                                                        , CURRENT_TIMESTAMP
                                                        , ". $_SESSION['myid'] ."
                                                        , '". $sNoticeText ."'
                                                    )
                                ;";

                    if ($nDeb == true)
                        ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)
                    {
                        $db         = new db();
                        $aDbResult  = $db->execute($sSqlNotice);
                        unset($db);

                        if ($aDbResult == false)
                        {
                            ProtocN("Contracts: Problems occurred when saving", $sSqlNotice, false, __FUNCTION__, __LINE__, "Err.log");
                            $sMsg .= "Contracts: Problems occurred when saving <br>";
                        }
                    }
                    else
                        ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                }
            }


//---
//- Contract Boarding Dropoff anlegen
//---
            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                $sSqlBoardingDropOff = "INSERT INTO ContractBoardingDropoff
                                                (
                                                    ContractRefID
                                                    , PmscName
                                                    , BoardingPoint
                                                    , BoardingEta
                                                    , DropOffPoint
                                                    , DropOffEta
                                                    , fk_pmsc
                                                )
                                            VALUES
                                                (
                                                    ". $nNewContractID ."
                                                    , '". $sPmscName ."'
                                                    , '". $sBoardingPoint ."'
                                                    , ". sqlPrepareDate($sBoardingEta, $sBoardingTime) ."
                                                    , '". $sDropOffPoint ."'
                                                    , ". sqlPrepareDate($sDropOffEta, $sDropOffTime) ."
                                                    , ". $sPmscId   ."
                                                )
                    ;";

                if ($nDeb == true)
                    ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false)
                {
                    $db         = new db();
                    $aDbResult  = $db->execute($sSqlBoardingDropOff);
                    unset($db);

                    if ($aDbResult == false)
                    {
                        ProtocN("Contracts: Problems occurred when saving", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, "Err.log");
                        $sMsg .= "Contracts: Problems occurred when saving <br>";
                    }
                }
                else
                    ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }


//---
//- Contract Via Ports anlegen
//---
            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
                {
                    $sViaPort   = SecureInput($aPostData['ViaPort'][$nViaKey]);
                    $sViaEta    = sqlPrepareDate(SecureInput($aPostData['ViaPortEta'][$nViaKey]));
                    $sViaEtd    = sqlPrepareDate(SecureInput($aPostData['ViaPortEtd'][$nViaKey]));

                    if ($sViaPort == "")
                        continue;

                    $sSqlViaPorts = "INSERT INTO ContractViaPorts
                                                    (
                                                        ContractRefID
                                                        , ViaLfdNr
                                                        , Port
                                                        , Eta
                                                        , Etd
                                                    )
                                                VALUES
                                                    (
                                                        ". $nNewContractID ."
                                                        , ". $nViaKey ."
                                                        , '". $sViaPort ."'
                                                        , ". $sViaEta ."
                                                        , ". $sViaEtd ."
                                                    )
                        ;";

                    if ($nDeb == true)
                        ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)
                    {
                        $db         = new db();
                        $aDbResult  = $db->execute($sSqlViaPorts);
                        unset($db);

                        if ($aDbResult == false)
                        {
                            ProtocN("Contracts: Problems occurred when saving", $sSqlViaPorts, false, __FUNCTION__, __LINE__, "Err.log");
                            $sMsg .= "Contracts: Problems occurred when saving <br>";
                        }
                    }
                    else
                        ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                } // foreach
            }

            if ($sMsg == "")                                        // Wenn kein Fehler vorliegt
            {
                InsertContractLastAction($nNewContractID, "Create New Transit");    // Last Action schreiben
                $bSendNewContractAlert = true;                      // eMail Alert senden
            }
        } // Ende neuen Contract anlegen


//---
//- Transaction Commit
//---
        if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
        {
            $sSqlContractCommit = "COMMIT;";

            if ($nDeb == true)
                ProtocN("Contracts: ContractsSave (Commit Transaction): sSqlContractCommit", $sSqlContractCommit, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false)
            {
                $db         = new db();
                $aDbResult  = $db->execute($sSqlContractCommit);
                unset($db);

                if ($aDbResult == false)
                {
                    ProtocN("Contracts: Problems occurred when Execute", $sSqlContractCommit, false, __FUNCTION__, __LINE__, "Err.log");
                    $sMsg .= "Contracts: Problems occurred when Execute<br>";
                }
            }
            else
                ProtocN("Contracts: sSqlContractCommit", $sSqlContractCommit, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }
    } // foreach


//---
//- Mail Alert Flags auswerten
//---
    if ($bEmailAUS == false)                                    // eMail aktiviert
    {
        if ($bSendNewContractAlert == true)
            SendEmailAlert(1, $nContractId, "", "", __FUNCTION__, __LINE__);    // New Transit

        if ($bSendEtaUpdateAlert == true)
            SendEmailAlert(3, $nContractId, "", "", __FUNCTION__, __LINE__);    // Eta Update
    }

    $aMsg['Err'] = $sMsg;
    $aMsg['CRefId'] = $nContractId;
    $aMsg['Warn'] = $aCheckMsg['Warn'];

    return $aMsg;
} // ContractsSave()


//---------------------------------------------------------------------------
//- Name        :   ContractsTempSave                                       -
//- Descript    :   Temp Speichern der erfassten Contract Daten             -
//- Args        :   (array)  $aPostData     - POST Daten                    -
//-                 (array)  $aGetData      - GET Daten                     -
//-                 (array)  $aUserData     - UserDaten                     -
//-                 (string) $sTempSaveName - Temp Speicher Name            -
//-                 (int)    $nCoId         - TMP Contract ID               -
//-                 (int)    $nWaIoRegion   - Region                        -
//- Ret-Values  :   (string) $sMsg          - Fehlermessage                 -
//- created     :   10.02.2015 - B. Fischer                                 -
//- change      :    5.03.2015 - B. Fischer                                 -
//-                     - $nUrgent zugefuegt                                -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - nChartererID zugefuegt                            -
//-                 27.11.2017 - B. Fischer                                 -
//-                     - $nGuardconBox3ID + $nGuardconBox3Typ zugefuegt    -
//-                 25.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc eingebunden                      -
//-                  4.10.2018 - B. Fischer                                 -
//-                     - MSSqlRealEscapeString fuer Boarding-/DropOffPoint -
//-                 27.06.2019 - B. Fischer                                 -
//-                     - $nWaIoRegion zugefuegt                            -
//-                     - Speichern Westafrica + IndianOcean mit Term 4     -
//-                             eingebunden                                 -
//-                 16.03.2020 - B. Fischer                                 -
//-                     - $sPmscTermsId auf NULL setzen, wenn nicht vorh.   -
//---------------------------------------------------------------------------

function ContractsTempSave($aPostData, $aGetData, $aUserData, $sTempSaveName, $nCoId, $nWaIoRegion)
{
    $aCheckMsg = [];
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    global $aUseContract;                                           // Condition Array

    $aContractData  = [];                                      // Contract Daten array
    $aMsg           = [];                                      // Message array
    $nDeb           = false;                                        // Debug
    $nDefIdx        = 1;                                            // default Index
    $sMsg           = "";                                           // Messagestring
    
    if ($bSqlExecAUS == true)
    {
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        ProtocN("Contracts: sTempSaveName", $sTempSaveName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        DebugArray($aPostData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData");  // Debugausgabe des Arrays
    }

    //DebugArray($aPostData, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData");    // Debugausgabe des Arrays


//---
//- Einlesen und ueberpruefen der POST Daten
//---
    $sIMO                   = SecureInput(sqlPrepareNumber($aPostData['IMO'], "0"));
    $sVesselInContract      = SecureInput($aPostData['VesselInContract']);
    $sYearBuild             = SecureInput($aPostData['YearBuild']);
    $sVesselType            = SecureInput($aPostData['VesselType']);
    $sVesselLength          = SecureInput($aPostData['VesselLength']);
    $sVesselWidth           = SecureInput($aPostData['VesselWidth']);
    $sVesselSpeed           = SecureInput($aPostData['VesselSpeed']);
    $sFlagId                = SecureInput($aPostData['FlagId']);
    $sPortOrigin            = SecureInput($aPostData['PortOrigin']);
    $sPortDestination       = SecureInput($aPostData['PortDestination']);
    $sCharterer             = SecureInput($aPostData['Charterer']);
    $nChartererID           = SecureInput($aPostData['ChartererID']);
    $nGuardconBox3ID        = SecureInput($aPostData['GuardconBox3ID']);
    $nGuardconBox3Typ       = SecureInput($aPostData['GuardconBox3Typ']);
    $sIntRefNo              = MSSqlRealEscapeString(SecureInput($aPostData['IntRefNo']));
    $sCompanyId             = SecureInput($aPostData['CompanyID']);
    $sRoleId                = SecureInput($aPostData['RoleID']);
    $sUserId                = $_SESSION['myid'];
    $sOperationsSo          = MSSqlRealEscapeString(SecureInput($aPostData['OperationsSo']));
    $sPuIClub               = SecureInput($aPostData['PuIClub']);
    $sBoardingPoint         = MSSqlRealEscapeString(SecureInput($aPostData['BoardingPoint']));
    $sBoardingEta           = SecureInput($aPostData['BoardingEta']);
    $sBoardingTime          = SecureInput($aPostData['BoardingTime']);
    $sDropOffPoint          = MSSqlRealEscapeString(SecureInput($aPostData['DropOffPoint']));
    $sDropOffEta            = SecureInput($aPostData['DropOffEta']);
    $sDropOffTime           = SecureInput($aPostData['DropOffTime']);
    $sTotalTime             = SecureInput($aPostData['TotalTime']);
    $sUseCondition          = SecureInput($aPostData['UseCondition']);
    $nActFreeboard          = SecureInput($aPostData['ActFreeboard']);
    $sActSpeed              = SecureInput($aPostData['ActSpeed']);
    $sNatCaptain            = SecureInput($aPostData['NatCaptain']);
    $sNatOfficers           = SecureInput($aPostData['NatOfficers']);
    $sNatCrew               = SecureInput($aPostData['NatCrew']);
    $sBmp4YesNo             = SecureInput($aPostData['Bmp4YesNo']);
    $sFaYesNo               = SecureInput($aPostData['FaYesNo']);
    $sActInformation        = MSSqlRealEscapeString(SecureInput($aPostData['ActInformation']));
    $sNoticeText            = MSSqlRealEscapeString(SecureInput($aPostData['contract_notice']));

    $sUseCondition == "" ? $sUseCondition = 3 : "";
    $sBmp4YesNo == 'Yes' ? $sBmp4YesNo    = 1 : $sBmp4YesNo = 0;
    $sFaYesNo   == 'Yes' ? $sFaYesNo      = 1 : $sFaYesNo   = 0;

    isset($aPostData['Urgent']) ? $nUrgent = 1 : $nUrgent = 0;
    $nGuardconBox3ID = $nGuardconBox3Typ < 2    ? 0 : $nGuardconBox3ID;
    $nChartererID    = $nChartererID == ""      ? 0 : $nChartererID;

    $nCtrWithoutPmsc = SecureInput(sqlPrepareNumber($aPostData['CtrWithoutPmsc'], "0"));
    $nWestafrica     = SecureInput(sqlPrepareNumber($aPostData['Westafrica'], "0"));
    $nIndianOcean    = SecureInput(sqlPrepareNumber($aPostData['IndianOcean'], "0"));
    $nWaIoRegion     = $nWestafrica == 1 ? WESTAFRICA : ($nIndianOcean == 1 ? INDIANOCEAN : 0);


//---
//- Datum / Zeit formatieren
//---
    strpos((string) $sBoardingTime, '.') == 2 ? $sBoardingTime[2] = ':' : '';
    strpos((string) $sDropOffTime, '.')  == 2 ? $sDropOffTime[2]  = ':' : '';


//---
//- Text (Kommunikation) aufbereiten
//---
    $sNoticeText = ltrim($sNoticeText);


//---
//- Transaction Start
//---
    $db                 = new db();                                 // neue DB Opject
    $sSqlContractStart  = "START TRANSACTION;";

    //ProtocN("Contracts: (Begin Transaction) sSqlContractStart", $sSqlContractStart, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $aDbResult  = true; //$db->execute($sSqlContractStart);

        if ($aDbResult == false)
        {
            ProtocN("Contracts: Problems occurred when Execute", $sSqlContractStart, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg .= "Contracts: Problems occurred when Execute<br>";
        }
    }
    else
        ProtocN("Contracts: (Begin Transaction) sSqlContractStart", $sSqlContractStart, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


    if ($nCoId == 0)                                                // Temp DB ID
    {
//---
//- Neuen Temp Kontract speichern
//---
        if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
        {
            $sSqlTmpContract = "    INSERT INTO TmpContracts
                                            (
                                                CtName
                                                , IMO
                                                , VesselName
                                                , YearBuild
                                                , VesselType
                                                , VesselLength
                                                , VesselWidth
                                                , VesselSpeed
                                                , FlagID
                                                , PortOrigin
                                                , PortDestination
                                                , Charterer
                                                , ChartererID
                                                , GuardconBox3ID
                                                , GuardconBox3Typ
                                                , IntRefNo
                                                , CompanyID
                                                , RoleID
                                                , UserID
                                                , DateCreate
                                                , OperationsSo
                                                , PuIClub
                                                , BoardingPoint
                                                , BoardingEta
                                                , DropOffPoint
                                                , DropOffEta
                                                , TotalTime
                                                , UseCondition
                                                , ActFreeboard
                                                , ActSpeed
                                                , NatCaptain
                                                , NatOfficers
                                                , NatCrew
                                                , Bmp4YesNo
                                                , FaYesNo
                                                , ActInformation
                                                , NoticeText
                                                , Urgent
                                                , CtrWithoutPmsc
                                                , Westafrica
                                                , IndianOcean
                                            )
                                        VALUES
                                            (
                                                '". $sTempSaveName ."'
                                                , ". $sIMO ."
                                                , '". $sVesselInContract ."'
                                                , '". $sYearBuild ."'
                                                , '". $sVesselType ."'
                                                , '". $sVesselLength ."'
                                                , '". $sVesselWidth ."'
                                                , '". $sVesselSpeed ."'
                                                , ". $sFlagId ."
                                                , '". $sPortOrigin ."'
                                                , '". $sPortDestination ."'
                                                , '". $sCharterer ."'
                                                , '". $nChartererID ."'
                                                , ". $nGuardconBox3ID ."
                                                , ". $nGuardconBox3Typ ."
                                                , '". $sIntRefNo ."'
                                                , ". $sCompanyId ."
                                                , '". $sRoleId ."'
                                                , ". $sUserId ."
                                                , CURRENT_TIMESTAMP
                                                , '". $sOperationsSo ."'
                                                , '". $sPuIClub ."'
                                                , '". $sBoardingPoint ."'
                                                , ". sqlPrepareDate($sBoardingEta, $sBoardingTime) ."
                                                , '". $sDropOffPoint ."'
                                                , ". sqlPrepareDate($sDropOffEta, $sDropOffTime) ."
                                                , '". $sTotalTime ."'
                                                , ". $sUseCondition ."
                                                , '". $nActFreeboard ."'
                                                , '". $sActSpeed ."'
                                                , '". $sNatCaptain ."'
                                                , '". $sNatOfficers ."'
                                                , '". $sNatCrew ."'
                                                , ". $sBmp4YesNo ."
                                                , ". $sFaYesNo ."
                                                , '". $sActInformation ."'
                                                , '". $sNoticeText ."'
                                                , ". $nUrgent ."
                                                , ". $nCtrWithoutPmsc ."
                                                , ". $nWestafrica ."
                                                , ". $nIndianOcean ."

                                            )
                                ;";
            //ProtocN("Contracts: sSqlTmpContract", $sSqlTmpContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false)
            {
                $aDbResult      = $db->execute($sSqlTmpContract);
                $nTmpContractId = $db->insert_id();

                if ($aDbResult == false)
                {
                    ProtocN("Contracts: Problems occurred when saving", $sSqlTmpContract, false, __FUNCTION__, __LINE__, "Err.log");
                    $sMsg .= "Contracts: Problems occurred when saving <br>";
                }

                if ($nTmpContractId == "")
                {
                    ProtocN("Contracts: No Insert Id 'nTmpContractId'", $nTmpContractId, false, __FUNCTION__, __LINE__, "Err.log");
                    $sMsg .= "Contracts: No Insert Id 'nTmpContractId'<br>";
                }
            }
            else
                ProtocN("Contracts: sSqlTmpContract", $sSqlTmpContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }


//---
//- Neuen Temp PMSC zu Contract speichern
//---
        if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
        {
            if ((is_countable($aPostData['PmscId']) ? count($aPostData['PmscId']) : 0) > 0)                    // Nur wenn PMSCs selektiert wurden
            {
                foreach ($aPostData['PmscId'] AS $nPdKey => $aPmscEntry)
                {
                    if ($aPmscEntry == "")                          // Keine ID ?
                        continue;                                   // uebergehen

                    $sPmscName      = MSSqlRealEscapeString(GetPmscNameById($aPmscEntry));
                    $sPmscId        = $aPmscEntry;
                    $sMrqTermsId1   = 0;
                    $sMrqTermsId2   = 0;
                    $sMrqTermsId3   = 0;

                    $nTermCompany = GetTermCompany($aUseContract, $sUseCondition, $aPostData, $sPmscId, $nContractRefId);   // Company Terms ermitteln

                    if ($nWaIoRegion == INDIANOCEAN)                // Terms fuer Indian Ocean
                    {
                        for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)
                        {
                            $aTerms = GetTermsByCompanyId($nTermCompany, $nTermNr); // Terms ermitteln
                            //DebugArray($aTerms, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms 2", DEBUG_LOGFILE); // Debugausgabe des Arrays

                            if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                 // Button anzeigen, wenn Term vorhanden
                            {
                                if ($aTerms[$nDefIdx]['ButtonText'] != "")  // Nur wenn Button Text vorhanden
                                {
                                    //ProtocN("Contracts: ButtonText", $aTerms[$nDefIdx]['ButtonText'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                    $sTmpTerm = "sMrqTermsId".$nTermNr;     // Variable erzeugen
                                    //ProtocN("Contracts: sTmpTerm", $sTmpTerm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                    ${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];   // Wert in Variable speichern
                                }
                            }
                        } // for

                        //ProtocN("Contracts: sMrqTermsId1", $sMrqTermsId1, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //ProtocN("Contracts: sMrqTermsId2", $sMrqTermsId2, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //ProtocN("Contracts: sMrqTermsId3", $sMrqTermsId3, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    }
                    else                                            // Terms fuer West Afrika
                    {
                        $aTerms = GetTermsByCompanyId($nTermCompany, 4);    // Terms ermitteln
                        //DebugArray($aTerms, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms 2", DEBUG_LOGFILE); // Debugausgabe des Arrays

                        if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                     // Button anzeigen, wenn Term vorhanden
                        {
                            if ($aTerms[$nDefIdx]['ButtonText'] != "")  // Nur wenn Button Text vorhanden
                            {
                                //ProtocN("Contracts: ButtonText", $aTerms[$nDefIdx]['ButtonText'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                $sTmpTerm = "sPmscTermsId";             // Variable erzeugen
                                //ProtocN("Contracts: sTmpTerm", $sTmpTerm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                ${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];   // Wert in Variable speichern
                            }
                        }
                        //ProtocN("Contracts: sPmscTermsId", $sPmscTermsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    }

                    //ProtocN("Contracts: sMrqTermsId1", $sMrqTermsId1, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    //ProtocN("Contracts: sMrqTermsId2", $sMrqTermsId2, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    //ProtocN("Contracts: sMrqTermsId3", $sMrqTermsId3, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    //ProtocN("Contracts: sPmscTermsId", $sPmscTermsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $sPmscTermsId = $sPmscTermsId == "" ? "null" : $sPmscTermsId;       // Null, wenn keine ID vorhanden
                    //ProtocN("Contracts: sPmscTermsId", $sPmscTermsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    $sSqlTmpPmsc = "    INSERT INTO TmpContractPmsc
                                                (
                                                    TmpContractID
                                                    , PmscID
                                                    , TermID1
                                                    , TermID2
                                                    , TermID3
                                                    , PmscTermsId

                                                )
                                            VALUES
                                                (
                                                    ". $nTmpContractId ."
                                                    , ". $aPmscEntry ."
                                                    , ". $sMrqTermsId1 ."
                                                    , ". $sMrqTermsId2 ."
                                                    , ". $sMrqTermsId3 ."
                                                    , ". $sPmscTermsId ."
                                                )
                                    ;";
                    //ProtocN("Contracts: sSqlTmpPmsc", $sSqlTmpPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)
                    {
                        $aDbResult  = $db->execute($sSqlTmpPmsc);

                        if ($aDbResult == false)
                        {
                            ProtocN("Contracts: Problems occurred when saving", $sSqlTmpPmsc, false, __FUNCTION__, __LINE__, "Err.log");
                            $sMsg .= "Contracts: Problems occurred when saving <br>";
                        }
                    }
                    else
                        ProtocN("Contracts: sSqlTmpPmsc", $sSqlTmpPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                } // foreach
            }
        }


//---
//- Neue Tmp Via Ports anlegen
//---
        if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
        {
            foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
            {
                $sViaPort   = SecureInput($aPostData['ViaPort'][$nViaKey]);
                $sViaEta    = sqlPrepareDate(SecureInput($aPostData['ViaPortEta'][$nViaKey]));
                $sViaEtd    = sqlPrepareDate(SecureInput($aPostData['ViaPortEtd'][$nViaKey]));

                if ($sViaPort == "none")
                    continue;

                $sSqlTmpViaPorts = "    INSERT INTO TmpContractVia
                                                (
                                                    TmpContractID
                                                    , ViaLfdNr
                                                    , ViaPort
                                                    , Eta
                                                    , Etd
                                                )
                                            VALUES
                                                (
                                                    ". $nTmpContractId ."
                                                    , ". $nViaKey ."
                                                    , '". $sViaPort ."'
                                                    , ". $sViaEta ."
                                                    , ". $sViaEtd ."
                                                )
                                ;";
                //ProtocN("Contracts: sSqlTmpViaPorts", $sSqlTmpViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false)
                {
                    $aDbResult  = $db->execute($sSqlTmpViaPorts);

                    if ($aDbResult == false)
                    {
                        ProtocN("Contracts: Problems occurred when saving", $sSqlTmpViaPorts, false, __FUNCTION__, __LINE__, "Err.log");
                        $sMsg .= "Contracts: Problems occurred when saving <br>";
                    }
                }
                else
                    ProtocN("Contracts: sSqlTmpViaPorts", $sSqlTmpViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            } // foreach
        } // if Msg
    } // $nCoId
    else                                                            // Update bestehenden Temp Kontrakt
    {
//---
//- Temp Kontract Update
//---
        $sSqlTmpContract = "    UPDATE  TmpContracts
                                SET     IMO                 = ". $sIMO ."
                                        , VesselName        = '". $sVesselInContract ."'
                                        , YearBuild         = '". $sYearBuild ."'
                                        , VesselType        = '". $sVesselType ."'
                                        , VesselLength      = '". $sVesselLength ."'
                                        , VesselWidth       = '". $sVesselWidth ."'
                                        , VesselSpeed       = '". $sVesselSpeed ."'
                                        , FlagID            = ". $sFlagId ."
                                        , PortOrigin        = '". $sPortOrigin ."'
                                        , PortDestination   = '". $sPortDestination ."'
                                        , Charterer         = '". $sCharterer ."'
                                        , ChartererID       = '". $nChartererID ."'
                                        , GuardconBox3ID    = ". $nGuardconBox3ID ."
                                        , GuardconBox3Typ   = ". $nGuardconBox3Typ ."
                                        , IntRefNo          = '". $sIntRefNo ."'
                                        , CompanyID         = ". $sCompanyId ."
                                        , RoleID            = '". $sRoleId ."'
                                        , UserID            = ". $sUserId ."
                                        , DateCreate        = CURRENT_TIMESTAMP
                                        , OperationsSo      = '". $sOperationsSo ."'
                                        , PuIClub           = '". $sPuIClub ."'
                                        , BoardingPoint     = '". $sBoardingPoint ."'
                                        , BoardingEta       = ". sqlPrepareDate($sBoardingEta, $sBoardingTime) ."
                                        , DropOffPoint      = '". $sDropOffPoint ."'
                                        , DropOffEta        = ". sqlPrepareDate($sDropOffEta, $sDropOffTime) ."
                                        , TotalTime         = '". $sTotalTime ."'
                                        , UseCondition      = ". $sUseCondition ."
                                        , ActFreeboard      = '". $nActFreeboard ."'
                                        , ActSpeed          = '". $sActSpeed ."'
                                        , NatCaptain        = '". $sNatCaptain ."'
                                        , NatOfficers       = '". $sNatOfficers ."'
                                        , NatCrew           = '". $sNatCrew ."'
                                        , Bmp4YesNo         = ". $sBmp4YesNo ."
                                        , FaYesNo           = ". $sFaYesNo ."
                                        , ActInformation    = '". $sActInformation ."'
                                        , NoticeText        = '". $sNoticeText ."'
                                        , Urgent            = ". $nUrgent ."
                                        , CtrWithoutPmsc    = ". $nCtrWithoutPmsc ."
                                        , Westafrica        = ". $nWestafrica ."
                                        , IndianOcean       = ". $nIndianOcean ."
                                WHERE   ID = ". $nCoId ."

                            ;";
        //ProtocN("Contracts: sSqlTmpContract", $sSqlTmpContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $aDbResult  = $db->execute($sSqlTmpContract);

            if ($aDbResult == false)
            {
                ProtocN("Contracts: Problems occurred when saving", $sSqlTmpContract, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "Contracts: Problems occurred when saving <br>";
            }
        }
        else
            ProtocN("Contracts: sSqlTmpContract", $sSqlTmpContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

//---
//- Temp PMSC update
//---
        if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
        {
            $sSqlDelTmpPmsc = "DELETE FROM TmpContractPmsc WHERE TmpContractID = ". $nCoId .";";
            //ProtocN("Contracts: sSqlDelTmpPmsc", $sSqlDelTmpPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false)
                $aDbResult  = $db->execute($sSqlDelTmpPmsc);

            if ((is_countable($aPostData['PmscId']) ? count($aPostData['PmscId']) : 0) > 0)                    // Nur wenn PMSCs selektiert wurden
            {
                foreach ($aPostData['PmscId'] AS $nPdKey => $aPmscEntry)
                {
                    if ($aPmscEntry == "")                          // Keine ID ?
                        continue;                                   // uebergehen

                    $sPmscName      = MSSqlRealEscapeString(GetPmscNameById($aPmscEntry));
                    $sPmscId        = $aPmscEntry;
                    $sMrqTermsId1   = 0;
                    $sMrqTermsId2   = 0;
                    $sMrqTermsId3   = 0;

                    $nTermCompany = GetTermCompany($aUseContract, $sUseCondition, $aPostData, $sPmscId, $nContractRefId);   // Company Terms ermitteln

                    if ($nWaIoRegion == INDIANOCEAN)                        // Terms fuer Indian Ocean
                    {
                        for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)
                        {
                            $aTerms = GetTermsByCompanyId($nTermCompany, $nTermNr); // Terms ermitteln
                            //DebugArray($aTerms, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms 2", DEBUG_LOGFILE); // Debugausgabe des Arrays

                            if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                         // Button anzeigen, wenn Term vorhanden
                            {
                                if ($aTerms[$nDefIdx]['ButtonText'] != "")  // Nur wenn Button Text vorhanden
                                {
                                    //ProtocN("Contracts: ButtonText", $aTerms[$nDefIdx]['ButtonText'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                    $sTmpTerm = "sMrqTermsId".$nTermNr;     // Variable erzeugen
                                    //ProtocN("Contracts: sTmpTerm", $sTmpTerm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                    ${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];   // Wert in Variable speichern
                                }
                            }
                        } // for

                        //ProtocN("Contracts: sMrqTermsId1", $sMrqTermsId1, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //ProtocN("Contracts: sMrqTermsId2", $sMrqTermsId2, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //ProtocN("Contracts: sMrqTermsId3", $sMrqTermsId3, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    }
                    else                                                    // Terms fuer West Afrika
                    {
                        $aTerms = GetTermsByCompanyId($nTermCompany, 4);    // Terms ermitteln

                        if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)                             // Button anzeigen, wenn Term vorhanden
                        {
                            if ($aTerms[$nDefIdx]['ButtonText'] != "")      // Nur wenn Button Text vorhanden
                            {
                                //ProtocN("Contracts: ButtonText", $aTerms[$nDefIdx]['ButtonText'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                $sTmpTerm = "sPmscTermsId";                 // Variable erzeugen
                                //ProtocN("Contracts: sTmpTerm", $sTmpTerm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                                ${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];       // Wert in Variable speichern
                            }
                        }
                    }

                    $sPmscTermsId = $sPmscTermsId == "" ? "null" : $sPmscTermsId;   // Null, wenn keine ID vorhanden

                    $sSqlTmpPmsc = "    INSERT INTO TmpContractPmsc
                                                (
                                                    TmpContractID
                                                    , PmscID
                                                    , TermID1
                                                    , TermID2
                                                    , TermID3
                                                    , PmscTermsId
                                                )
                                            VALUES
                                                (
                                                    ". $nCoId ."
                                                    , ". $aPmscEntry ."
                                                    , ". $sMrqTermsId1 ."
                                                    , ". $sMrqTermsId2 ."
                                                    , ". $sMrqTermsId3 ."
                                                    , ". $sPmscTermsId ."
                                                )
                                    ;";
                    //ProtocN("Contracts: sSqlTmpPmsc", $sSqlTmpPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)
                    {
                        $aDbResult  = $db->execute($sSqlTmpPmsc);

                        if ($aDbResult == false)
                        {
                            ProtocN("Contracts: Problems occurred when saving", $sSqlTmpPmsc, false, __FUNCTION__, __LINE__, "Err.log");
                            $sMsg .= "Contracts: Problems occurred when saving <br>";
                        }
                    }
                    else
                        ProtocN("Contracts: sSqlTmpPmsc", $sSqlTmpPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                } // foreach
            }
        }

//---
//- Neue Tmp Via Ports anlegen
//---
        if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
        {
            $sSqlDelTmpVia = "DELETE FROM TmpContractVia WHERE TmpContractID = ". $nCoId .";";
            //ProtocN("Contracts: sSqlDelTmpVia", $sSqlDelTmpVia, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false)
                $aDbResult  = $db->execute($sSqlDelTmpVia);

            if ((is_countable($aPostData['ViaPort']) ? count($aPostData['ViaPort']) : 0) > 0)                   // Nur wenn Via Port vorhanden
            {
                foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
                {
                    $sViaPort   = SecureInput($aPostData['ViaPort'][$nViaKey]);
                    $sViaEta    = sqlPrepareDate(SecureInput($aPostData['ViaPortEta'][$nViaKey]));
                    $sViaEtd    = sqlPrepareDate(SecureInput($aPostData['ViaPortEtd'][$nViaKey]));

                    if ($sViaPort == "none")
                        continue;

                    $sSqlTmpViaPorts = "    INSERT INTO TmpContractVia
                                                    (
                                                        TmpContractID
                                                        , ViaLfdNr
                                                        , ViaPort
                                                        , Eta
                                                        , Etd
                                                    )
                                                VALUES
                                                    (
                                                        ". $nCoId ."
                                                        , ". $nViaKey ."
                                                        , '". $sViaPort ."'
                                                        , ". $sViaEta ."
                                                        , ". $sViaEtd ."
                                                    )
                                    ;";
                    //ProtocN("Contracts: sSqlTmpViaPorts", $sSqlTmpViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)
                    {
                        $aDbResult  = $db->execute($sSqlTmpViaPorts);

                        if ($aDbResult == false)
                        {
                            ProtocN("Contracts: Problems occurred when saving", $sSqlTmpViaPorts, false, __FUNCTION__, __LINE__, "Err.log");
                            $sMsg .= "Contracts: Problems occurred when saving <br>";
                        }
                    }
                    else
                        ProtocN("Contracts: sSqlTmpViaPorts", $sSqlTmpViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                } // foreach
            }
        } // if Msg
    } // update


//---
//- Transaction Commit
//---
    if ($sMsg == "")                                            // Wenn kein Fehler vorliegt
    {
        $sSqlContractCommit = "COMMIT;";

        //ProtocN("Contracts: ContractsSave (Commit Transaction): sSqlContractCommit", $sSqlContractCommit, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $aDbResult  = $db->execute($sSqlContractCommit);

            if ($aDbResult == false)
            {
                ProtocN("Contracts: Problems occurred when Execute", $sSqlContractCommit, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "Contracts: Problems occurred when Execute<br>";
            }
        }
        else
            ProtocN("Contracts: sSqlContractCommit", $sSqlContractCommit, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }

    unset($db);

    $aMsg['Err'] = $sMsg;
    $aMsg['CRefId'] = $nContractId;
    $aMsg['Warn'] = $aCheckMsg['Warn'];

    return $aMsg;
} // ContractsTempSave()


//---------------------------------------------------------------------------
//- Name        :   CreateContractID                                        -
//- Descript    :   Erzeugen einer Contract ID                              -
//-                 Die ID setzt sich zusammen aus:                         -
//-                     - IMO ShipOwner Jahr Monat LfdNr                    -
//- Args        :   (string)  $sIMO         - IMO                           -
//-                 (string)  $sRoleID      - Role                          -
//-                 (string)  $sClientLfdNr - Client Lfd Nr                 -
//- Ret-Values  :   (string)  $sContractID  - neue Contract ID              -
//- created     :   27.12.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function CreateContractID($sIMO, $sRoleID, $sClientLfdNr, $nLfdContractNr)
{
    $sJahr  = date('Y');
    $sMonat = date('m');

    $sContractId = $sIMO."/".$sRoleID.$sClientLfdNr."/".$sJahr.$sMonat."/".$nLfdContractNr;

    return $sContractId;
} // CreateContractID()


//---------------------------------------------------------------------------
//- Name        :   CreateSortOptions                                       -
//- Descript    :   Array mit Sortieroptionen fuer Assoc Array erzeugen     -
//- Args        :   (string) $sDbOrder      - Sortierfolge                  -
//- Ret-Values  :   (array)  $aSortOptions  - Sortieroptionen               -
//- created     :   25.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function CreateSortOptions($sDbOrder)
{
    $aSortOptions = [];
    switch ($sDbOrder)
    {
        case "TimeSheet":
            $aSortOptions[0]['name'] = 'TsDateGmt';                 // Sortieren nach
            $aSortOptions[0]['sort'] = "ASC";                       // Aufsteigend
            $aSortOptions[0]['case'] = "TRUE";
            $aSortOptions[1]['name'] = 'TsTimeGmt';                 // Sortieren nach
            $aSortOptions[1]['sort'] = "ASC";                       // Aufsteigend
            $aSortOptions[1]['case'] = "TRUE";
            break;
    } // switch

    return $aSortOptions;
} // CreateSortOptions()


//---------------------------------------------------------------------------
//- Name        :   DateFilter                                              -
//- Descript    :   Datumsfilter                                            -
//- Args        :   (int)    $nList         - Listenart                     -
//-                 (int)    $sMode         - Modus                         -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (int)    $nCancelFilter - Cancel Filter ID              -
//-                 (int)    $nReederID     - Reeder ID                     -
//-                 (string) $sDateFrom     - Datum von                     -
//-                 (string) $sDateTo       - Datum bis                     -
//-                 (int)    $nRegFilterId  - Region Filter ID              -
//- Ret-Values  :   keine (void)                                            -
//- created     :   19.06.2013 - B. Fischer                                 -
//- change      :   11.02.2015 - B. Fischer                                 -
//-                     - $sRoleID zugefuegt                                -
//-                     - TMP_CONTRACTS ausnahme zugefuegt                  -
//-                 26.06.2019 - B. Fischer                                 -
//-                     - SelectWaIo() eingebunden                          -
//---------------------------------------------------------------------------

function DateFilter($nList, $sMode, $nMenuID, $sRoleID, $nCancelFilter, $nReederID, $sDateFrom, $sDateTo, $nRegFilterId)
{
    if ($nList != TMP_CONTRACTS)
    {
//---
//- From
//---
        HtmlMakeLabel("from entry ETA", "ohne_rahmen text_norm", "text-align:right;", 1);
        HtmlMakeInputField("DateFrom", "text", "width_80px", $sDateFrom, false, "", "", "", 2, "class='ohne_rahmen' nowrap",
                        "<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>");


//---
//- To
//---
        HtmlMakeLabel("to exit ETA", "ohne_rahmen text_norm", "text-align:right;", 1);
        HtmlMakeInputField("DateTo",   "text", "width_80px", $sDateTo,   false, "", "", "", 2, "class='ohne_rahmen' nowrap",
                        "<a href=\"javascript:OpenKalender('DateTo')\"><img src='images/calendar.png' border='0'></a>");

        SelectWaIo($nRegFilterId);                              // Selektion Region (Westafrika/Indian Ocean)

        HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFilter('". $nList ."', '". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
    }


    if (($nList == TMP_CONTRACTS) &&
        ($sRoleID == CLIENT_MRQ))
    {
        HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFilter('". $nList ."', '". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
    }

//  HtmlLeerTd(2, "ohne_rahmen");                                   // Leeres Tab
} // DateFilter()


//---------------------------------------------------------------------------
//- Name        :   DeclineContract                                         -
//- Descript    :   Contract ablehnen                                       -
//- Args        :   (int)    $nCwdId    - Contract DB ID                    -
//-                 (string) $sWho      - User                              -
//- Ret-Values  :   (string) $sMsg      - Message bei Fehler                -
//- created     :   17.01.2013 - B. Fischer                                 -
//- change      :   16.01.2014 - B. Fischer                                 -
//-                     - Decline by PMSC erzeugt eMail -> MRQ (edit_intern)-
//-                  7.07.2015 - B. Fischer                                 -
//-                     - SendEmailAlert() eingebunden                      -
//---------------------------------------------------------------------------

function DeclineContract($nCwdId, $sWho)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    global $bEmailAUS;                                              // eMail aktiviert
    $nDeb       = false;                                            // Debug
    $sMsg       = "";                                               // Messagestring
    $bSendMail  = false;                                            // Schalter fuer Mail versenden

    if ($sWho == "SO")
    {
        $sStateText = "DeclinedBySo ";
        $sByText    = "BySo";
        if ($bEmailAUS == false)                                    // eMail aktiviert
            $sMsg = SendEmailAlert(8, $nCwdId, "", "", __FUNCTION__, __LINE__);     // Declined by SM
    }
    elseif ($sWho == "PMSC")
    {
        $sStateText = "DeclinedByPmsc ";
        $sByText    = "ByPmsc";
        $bSendMail  = true;
        if ($bEmailAUS == false)                                    // eMail aktiviert
            $sMsg = SendEmailAlert(7, $nCwdId, "", "", __FUNCTION__, __LINE__);     // Declined by PMSC
    }
    else
        return "No User defined by saving decline state!";

    $sSqlContract = "   UPDATE  Contracts
                        SET     ". $sStateText ."   = CURRENT_TIMESTAMP,
                                ". $sByText ."      = '". $_SESSION['whoiswho'] ."'
                        WHERE   ID = ". $nCwdId ."
                    ;";

    if ($nDeb == true)
        ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSqlContract);
        unset($db);

        if ($aDbResult == false)
        {
            ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg .= "Contracts: Problems occurred when saving <br>";
        }
    }
    else
        ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    return $sMsg;
} // DeclineContract()


//---------------------------------------------------------------------------
//- Name        :   GetChartererNameById                                    -
//- Descript    :   Ermittelt den Charterer Namen anhand der ID aus DB      -
//- Args        :   (int)    $nChartererID      - Charterer ID              -
//-                 (int)    $nGuardconBox3Typ  - Box Typ                   -
//-                 (int)    $nGuardconBox3ID   - Guardcon Box ID           -
//- Ret-Values  :   (string) $sChartererName    - Charterer Name            -
//- created     :   12.11.2015 - B. Fischer                                 -
//- change      :   23.11.2017 - B. Fischer                                 -
//-                     - $nGuardconBox3Typ + $nGuardconBox3ID zugefuegt    -
//---------------------------------------------------------------------------

function GetChartererNameById($nChartererID, $nGuardconBox3Typ, $nGuardconBox3ID)
{
    //  ProtocN("Contracts: nChartererID", $nChartererID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //  ProtocN("Contracts: nGuardconBox3Typ", $nGuardconBox3Typ, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //  ProtocN("Contracts: nGuardconBox3ID", $nGuardconBox3ID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $sChartererName = "";                                           $sSql = match ($nGuardconBox3Typ) {
        1 => "   SELECT      GuardName           AS ChartererName
                        FROM        client_vessels
                        WHERE       ID = ". $nChartererID ."
                    ;",
        2 => "   SELECT      Box3NameLine1           AS ChartererName
                        FROM        ContractAltGuardconB3
                        WHERE       ID = ". $nGuardconBox3ID ."
                    ;",
        default => "   SELECT      ChartererName
                        FROM        Charterer
                        WHERE       ID = ". $nChartererID ."
                    ;",
    }; // switch

    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db     = new db();                                             // Neues DB Object
    $aDummy = $db->GetSqlValue($sSql, $sChartererName);             // Query
    unset($db);                                                     // Object zerstoeren

    return $sChartererName;                                         // Name zurueck
} // GetChartererNameById()


//---------------------------------------------------------------------------
//- Name        :   GetContractData                                         -
//- Descript    :   Contract Daten aus DB lesen                             -
//- Args        :   (string) $sRoleID       - Role                          -
//-                 (int)    $nCompanyID    - Company ID                    -
//-                 (array)  $aAccess4      - Access for                    -
//-                 (string) $sCoId         - Contract ID                   -
//-                 (int)    $nCBDID        - Aktuelle DB ID                -
//-                 (string) $sMode         - Modus                         -
//-                 (string) $sStep         - Blaetterfunktion              -
//-                 (int)    $nList         - Listenart                     -
//- Ret-Values  :   (array)  $aContractData - Contract Datenarray           -
//- created     :    4.12.2012 - B. Fischer                                 -
//- change      :   13.12.2012 - B. Fischer                                 -
//-                     - Zur Sicherheit sWhere String ueberpruefen, falls  -
//-                         kein WHERE vorhanden ADD <-> WHERE tauschen     -
//-                     - sRoleID zugefuegt (Ident des Users)               -
//-                 14.01.2013 - B. Fischer                                 -
//-                     - Atd1 in ActFreeboard geaendert                    -
//-                     - Atd2 in ActSpeed geaendert                        -
//-                     - Atd3 in ActInformation geaendert                  -
//-                     - Atd4 - 8 rausgenommen                             -
//-                 18.01.2013 - B. Fischer                                 -
//-                     - DB Abfrage erweiterung um Withdrawn, Decline      -
//-                         und Concluded                                   -
//-                  8.05.2013 - B. Fischer                                 -
//-                     - UserName, CompanyName + DateCreate zugefuegt      -
//-                 15.07.2013 - B. Fischer                                 -
//-                     - DateTime24Close zugefuegt                         -
//-                 24.07.2013 - B. Fischer                                 -
//-                     - StatementsLockFromSo, StatementsLockFromPmsc,     -
//-                         StatementsLockDateSo + StatementsLockDatePmsc   -
//-                         zugefuegt                                       -
//-                  4.11.2013 - B. Fischer                                 -
//-                     - WithdrawnTime, ConcludedByPmsc,                   -
//-                         ConcludedByPmscTime, ConcludedBySo,             -
//-                         ConcludedBySoTime, DeclinedByPmsc,              -
//-                         DeclinedByPmscTime, DeclinedBySo +              -
//-                         DeclinedBySoTime zugefuegt                      -
//-                 13.11.2013 - B. Fischer                                 -
//-                     - c.MrqTermsID zu c.MrqTermsID1 umbenannt           -
//-                     - c.MrqTermsID2 + c.MrqTermsID3 hinzugefuegt        -
//-                 14.11.2013 - B. Fischer                                 -
//-                     - c.SaveText (Text History) entfernt                -
//-                 26.11.2013 - B. Fischer                                 -
//-                     - c.UseCondition mit aus DB lesen                   -
//-                 17.03.2014 - B. Fischer                                 -
//-                     - c.FaYesNo mit aus DB lesen                        -
//-                 31.03.2014 - B. Fischer                                 -
//-                     - c.DateTime96 + c.DateTime120 zugefuegt            -
//-                 10.06.2014 - B. Fischer                                 -
//-                     - Charterer zugefuegt                               -
//-                 25.09.2014 - B. Fischer                                 -
//-                     - OperationsSo + OperationsPmsc zugefuegt           -
//-                  5.03.2015 - B. Fischer                                 -
//-                     - Urgent in Abfrage eingebunden                     -
//-                 15.09.2015 - B. Fischer                                 -
//-                     - VesselMail + VesselPhone eingebunden              -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - nChartererID zugefuegt                            -
//-                  8.12.2015 - B. Fischer                                 -
//-                     - FlagId aus Contract und nicht mehr aus Country    -
//-                 12.07.2017 - B. Fischer                                 -
//-                     - $aAccess4 zugefuegt                               -
//-                 28.06.2019 - B. Fischer                                 -
//-                     - PmscTermsId mit aus DB lesen                      -
//---------------------------------------------------------------------------

function GetContractData($sRoleID, $nCompanyID, $aAccess4, $sCoId, $nCDBID, $sMode, $sStep, $nList)
{
    $sVessels = null;
    $sAddWhere = null;
    $sAddSelect = null;
    $sOrder = "";

    switch ($sRoleID)
    {
        case CLIENT_PMSC:
            $sWhere = "WHERE fk_pmsc = ". $nCompanyID ." ";
            break;

        case CLIENT_REEDER:
        case CLIENT_BROKER:
            if ((is_countable($aAccess4) ? count($aAccess4) : 0) > 0)
            {
                $sCompanies = $nCompanyID.",";

                foreach ($aAccess4 AS $aAccess4Entry)
                {
                    $sCompanies .= $aAccess4Entry['fk_client'].", ";
                    $sVessels   .= $aAccess4Entry['fk_vessel'].", ";
                } // foreach

                $sCompanies = substr_replace($sCompanies, "", -2);  // letztes Komma entfernen
                $sVessels = substr_replace($sVessels, "", -2);      // letztes Komma entfernen
                //ProtocN("Contracts: sCompanies", $sCompanies, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: sVessels", $sVessels, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                $sWhere = "WHERE (c.CompanyID = ". $nCompanyID ." OR (c.CompanyID IN (". $sCompanies .") AND cv.fk_vessel IN (". $sVessels ."))) ";
            }
            else
                $sWhere = "WHERE CompanyID = ". $nCompanyID ." ";
            break;

        default:
            $sWhere = "";
            break;
    } // switch

    if ($nList == CONTRACTED_VOYAGES)
    {
        $sAddWhere .= " AND Proposed IS NOT NULL
                        AND Completed IS NULL
                        AND Withdrawn IS NULL
                        AND DeclinedBySo IS NULL
                        AND DeclinedByPmsc IS NULL
                        AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
                    ";
        $sOrder = "ORDER BY c.ID DESC";
    }
    elseif ($nList == CONCLUDED_CONTRACTS)
    {
        $sAddWhere .= " AND ConcludedBySo IS NOT NULL
                        AND ConcludedByPmsc IS NOT NULL
                        OR Withdrawn IS NOT NULL
                        OR DeclinedBySo IS NOT NULL
                        OR DeclinedByPmsc IS NOT NULL
                      ";
        $sOrder = "ORDER BY c.ID DESC";
    }
    elseif ($nList == ACCEPTED_CONTRACTS)
    {
        $sAddWhere .= " AND Accepted IS NOT NULL ";
    }
    elseif ($nList == PROPOSED_CONTRACTS)
        $sAddWhere .= " WHERE Proposed IS NOT NULL AND Accepted IS NULL ";

    if ($sStep == "first")                                          // Auf den ersten Satz
    {
        $sAddSelect = "LIMIT 1";
        $sOrder = "ORDER BY c.ID ASC";
    }
    elseif ($sStep == "last")                                       // Auf den letzten Satz
    {
        $sAddSelect = "LIMIT 1";
        $sOrder = "ORDER BY c.ID DESC";
    }
    elseif ($sStep == "previous")                                   // Einen Satz zurueck
    {
        if ($nCDBID != "")
        {
            $sAddCompany = $nCompanyID > 0 ? "AND CompanyID = ". $nCompanyID ."" : "";
            $sSql = "SELECT ID FROM Contracts WHERE ID < ". $nCDBID ." ". $sAddCompany ." ". $sAddWhere ." ORDER BY ID DESC LIMIT 1;";
            //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aDummy = $db->execute($sSql);

            $sAddSelect = "LIMIT 1";

            if ($db->num_rows() > 0)                                // einen Satz zurueck geht
            {
                //protoc("Previous geht", "");
                $sOrder = "ORDER BY c.ID DESC";
                $sAddWhere .= "AND c.ID < ". $nCDBID ."" ;
            }
            else                                                    // Geht nicht, also auf den ersten
                $sOrder = "ORDER BY c.ID ASC";                      //      also auf den ersten

            unset($db);
        }
    }
    elseif ($sStep == "next")                                       // Einen Satz weiter
    {
        if ($nCDBID != "")
        {
            $sAddCompany = $nCompanyID > 0 ? "AND CompanyID = ". $nCompanyID ."" : "";
            $sSql = "SELECT ID FROM Contracts WHERE ID > ". $nCDBID ." ". $sAddCompany ." ". $sAddWhere ." ORDER BY ID ASC LIMIT 1;";
            //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aDummy = $db->execute($sSql);

            if ($db->num_rows() > 0)                                // Weiter geht
            {
                //protoc("Next geht", "");
                $sOrder = "ORDER BY c.ID ASC";
                $sAddWhere .= "AND c.ID > ". $nCDBID ."";
            }

            unset($db);
        }
    }
    elseif ($sCoId != "")
        $sAddWhere = "AND ContractID = '". $sCoId ."'";


//---
//- Zur Sicherheit WHERE String ueberpruefen
//---
    if (($sWhere == "") && ((substr_compare(ltrim($sAddWhere), 'AND', 0, 3) == 0) || (substr_compare(ltrim($sAddWhere), ' AND', 0, 4) == 0)))
        $sAddWhere = substr_replace($sAddWhere, "WHERE ", 0, 4);


//---
//- Datensatz -> DB
//--

    $sSql = "   SELECT      c.ID,
                            c.ContractID,
                            c.IMO,
                            c.VesselName,
                            c.FlagID,
                            c.PortOrigin,
                            c.PortDestination,
                            c.RegionID,
                            c.CompanyID,
                            c.fk_pmsc,
                            c.Additionals,
                            c.ActFreeboard,
                            c.ActSpeed,
                            c.PuIClub,
                            c.NatCaptain,
                            c.NatOfficers,
                            c.NatCrew,
                            c.Bmp4YesNo,
                            c.FaYesNo,
                            c.ActInformation,
                            c.OwnerBrokerTermsID,
                            c.UseCondition,
                            c.MrqTermsID1,
                            c.MrqTermsID2,
                            c.MrqTermsID3,
                            c.PmscTermsId,
                            c.BySo,
                            c.ConcludeWithPricingID,
                            c.ByPmsc,
                            c.Charterer,
                            c.ChartererID,
                            c.GuardconBox3ID,
                            c.GuardconBox3Typ,
                            c.IntRefNo,
                            c.OperationsSo,
                            c.OperationsSoId,
                            c.OperationsPmsc,
                            c.AmendedGuardcon,
                            c.AmendedRuf,
                            c.AmendedSop,
                            c.AmendedAny,
                            c.Urgent,
                            c.CtrWithoutPmsc,
                            c.Westafrica,
                            c.IndianOcean,

                            DATE_FORMAT(c.PuIFrom, '%d.%m.%Y')                  AS  PuIFrom,
                            DATE_FORMAT(c.PuIUntil, '%d.%m.%Y')                 AS  PuIUntil,
                            DATE_FORMAT(c.VoyageStart, '%d.%m.%Y')              AS  VoyageStart,
                            DATE_FORMAT(c.VoyageEnd, '%d.%m.%Y')                AS  VoyageEnd,
                            DATE_FORMAT(c.Proposed, '%d.%m.%Y')                 AS  Proposed,
                            DATE_FORMAT(c.Withdrawn, '%d.%m.%Y')                AS  Withdrawn,
                            DATE_FORMAT(c.Withdrawn, '%H:%i:%s')                AS  WithdrawnTime,
                            DATE_FORMAT(c.ConcludedByPmsc, '%d.%m.%Y')          AS  ConcludedByPmsc,
                            DATE_FORMAT(c.ConcludedByPmsc, '%H:%i:%s')          AS  ConcludedByPmscTime,
                            DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')            AS  ConcludedBySo,
                            DATE_FORMAT(c.ConcludedBySo, '%H:%i:%s')            AS  ConcludedBySoTime,
                            DATE_FORMAT(c.DeclinedByPmsc, '%d.%m.%Y')           AS  DeclinedByPmsc,
                            DATE_FORMAT(c.DeclinedByPmsc, '%H:%i:%s')           AS  DeclinedByPmscTime,
                            DATE_FORMAT(c.DeclinedBySo, '%d.%m.%Y')             AS  DeclinedBySo,
                            DATE_FORMAT(c.DeclinedBySo, '%H:%i:%s')             AS  DeclinedBySoTime,
                            DATE_FORMAT(c.DateCreate, '%d.%m.%Y')               AS  DateCreate,
                            DATE_FORMAT(c.DateTime120, '%d.%m.%Y')              AS  Date120,
                            DATE_FORMAT(c.DateTime120, '%H:%i')                 AS  Time120,
                            DATE_FORMAT(c.DateTime96, '%d.%m.%Y')               AS  Date96,
                            DATE_FORMAT(c.DateTime96, '%H:%i')                  AS  Time96,
                            DATE_FORMAT(c.DateTime72, '%d.%m.%Y')               AS  Date72,
                            DATE_FORMAT(c.DateTime72, '%H:%i')                  AS  Time72,
                            DATE_FORMAT(c.DateTime48, '%d.%m.%Y')               AS  Date48,
                            DATE_FORMAT(c.DateTime48, '%H:%i')                  AS  Time48,
                            DATE_FORMAT(c.DateTime24, '%d.%m.%Y')               AS  Date24,
                            DATE_FORMAT(c.DateTime24, '%H:%i')                  AS  Time24,

                            CASE    WHEN (TIME_TO_SEC(TIMEDIFF(CURRENT_TIMESTAMP, Save24)) / 60) > 60
                                    THEN 1
                                    ELSE 0
                                    END                                         AS  DateTime24Close,
                            lcl.Name                                            AS  CompanyName,
                            lu.UserName                                         AS  UserName,
                            lu.eMail                                            AS  UserMail,
                            lu.Phone                                            AS  UserPhone,
                            lv.year_of_building                                 AS  YearOfBuild,
                            lv.length                                           AS  VesselLength,
                            lv.width                                            AS  VesselWidth,
                            lv.speed                                            AS  VesselSpeed,
                            lv.fk_flag                                          AS  VesselFlag,
                            lv.eMail                                            AS  VesselMail,
                            lv.SatPhone                                         AS  VesselPhone,
                            lc.flag                                             AS  Flagge,
                            lc.country                                          AS  FlagCountry,
                            lst.ShipType                                        AS  VesselType,
                            la.Name                                             AS  RegionName
                FROM        Contracts                                           AS  c
                LEFT JOIN   lov_vessels                                         AS  lv  ON  lv.IMO          = c.IMO
                LEFT JOIN   lov_ship_types                                      AS  lst ON  lst.ID          = lv.fk_type
                LEFT JOIN   lov_areas                                           AS  la  ON  la.ID           = c.RegionID
                LEFT JOIN   client_vessels                                      AS  cv  ON  cv.fk_vessel    = lv.ID
                LEFT JOIN   lov_countries                                       AS  lc  ON  lc.ID           = c.FlagID
                LEFT JOIN   lov_clients                                         AS  lcl ON  lcl.ID          = c.CompanyID
                LEFT JOIN   lov_user                                            AS  lu  ON  lu.User_ID      = c.UserID
                ". $sWhere ."
                ". $sAddWhere ."
                ". $sOrder ."
                ". $sAddSelect ."
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aContractData  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractData;
} // GetContractData()


//---------------------------------------------------------------------------
//- Name        :   GetLastSCNoFromContracts                                -
//- Descript    :   Auslesen der letzten Same Contract No (SCNo) aus der    -
//-                     Contracts (DB)                                      -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   (int) $nSCNo    - letzte Same Contract No (SCNo)        -
//- created     :   27.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetLastSCNoFromContracts()
{
    $nSCNo = 0;
    $sSql = "SELECT MAX(SCNo) FROM Contracts;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $nSCNo);
    unset($db);

    return $nSCNo;
} // GetLastSCNoFromContracts()


//---------------------------------------------------------------------------
//- Name        :   GetLfdContractNoByCompanyId                             -
//- Descript    :   Ermitteln der Lfd Contract No diese Contracterstellers  -
//- Args        :   (int)   $nCompanyId     - Company ID                    -
//- Ret-Values  :   (int)   $nLfdNr         - Laufende Nr                   -
//- created     :   27.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetLfdContractNoByCompanyId($nCompanyId)
{
    $sContractId = "";
    $sSql = "   SELECT      c.ContractID
                FROM        Contracts AS c
                WHERE       CompanyID = ". $nCompanyId ."
                ORDER BY    c.ID DESC
                LIMIT       1
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $sContractId);
    unset($db);

    if ($sContractId == "")                                         // Wenn keine Contract ID vorhanden
        $nLfdNr = 0;                                                // Lfd Nr = 0
    else
    {
        $aContractId = preg_split('[/]', $sContractId, 4, PREG_SPLIT_NO_EMPTY);
        //DebugArray($aContractId, "Contracts - GetLfdContractNoByCompanyId: aContractId");

        if ((is_countable($aContractId) ? count($aContractId) : 0) < 4)                                // Contract ID unvollstaendig
            $nLfdNr = -1;                                           // Fehler
        else
            $nLfdNr = $aContractId[3];                              // Lfd Nr uebernehmen
    }

    return $nLfdNr;                                                 // und zurueckgeben
} // GetLfdContractNoByCompanyId()


//---------------------------------------------------------------------------
//- Name        :   GetListContracts                                        -
//- Descript    :   Daten fuer Contract Listen aus DB lesen                 -
//- Args        :   (int)    $nList             - Listen Typ                -
//-                 (string) $sRoleID           - Role ID                   -
//-                 (int)    $nCompanyID        - Company ID                -
//-                 (array)  $aAccess4          - Access for                -
//-                 (int)    $nReederID         - Reeder ID                 -
//-                 (int)    $nCancelFilter     - Cancel Filter             -
//-                 (string) $sDateFrom         - Date From                 -
//-                 (string) $sDateTo           - Date To                   -
//-                 (bool)   $bStart            - Startaufruf               -
//-                 (int)    $nCtrWithoutPmsc   - Contr ohne PMSC           -
//-                 (string) $sDbOrder          - Sort Reihenfolge          -
//-                 (int)    $nRegFilterId      - Regionen Filter           -
//- Ret-Values  :   (array)  $aListContracts    - Contract Daten            -
//- created     :   10.07.2013 - B. Fischer                                 -
//- change      :   12.11.2013 - B. Fischer                                 -
//-                     - $nCancelFilter case 5 (Anzeige Declined) zugef.   -
//-                 16.01.2014 - B. Fischer                                 -
//-                     - ApproveDeclineByPmsc mit aus DB lesen             -
//-                 16.06.2014 - B. Fischer                                 -
//-                     - $nList == CONCLUDED_CONTRACTS zugefuegt           -
//-                     - Filter fuer DECLINED_CONTRACTS geaendert          -
//-                 19.06.2014 - B. Fischer                                 -
//-                     - Filter $sDateFrom + $sDateTo zugefuegt            -
//-                 10.09.2014 - B. Fischer                                 -
//-                     - $sDbOrder zugefuegt                               -
//-                     - BoardingEtaSort zugefuegt                         -
//-                     - DropOffEtaSort zugefuegt                          -
//-                 12.09.2014 - B. Fischer                                 -
//-                     - List Concluded ohne Completed                     -
//-                  3.02.2017 - B. Fischer                                 -
//-                     - if ($nList == CONTRACTED_VOYAGES) DeclinedByPmsc  -
//-                         mit auflisten                                   -
//-                 11.05.2017 - B. Fischer                                 -
//-                     - ConcludeDateSort + ConcludeDate zugefuegt         -
//-                 12.07.2017 - B. Fischer                                 -
//-                     - $aAccess4 zugefuegt                               -
//-                 29.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc zugefuegt                        -
//-                 14.02.2018 - B. Fischer                                 -
//-                     - LEFT JOIN client_vessels - CompanyID zugefuegt    -
//-                 28.02.2018 - B. Fischer                                 -
//-                     - sAddSelect + sAddLeftJoin fuer Final Invoice zugef.-
//-                 26.06.2019 - B. Fischer                                 -
//-                     - $nRegFilterId zugefuegt                           -
//---------------------------------------------------------------------------

function GetListContracts($nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $nSCNo = 0, $bStart = false, $nCtrWithoutPmsc = 0, $sDbOrder = "", $nRegFilterId)
{
    $sVessels = null;
    $sWhere         = "";                                           // Where Add String
    $sAddSelect     = "";                                           // Select Add String
    $sAddLeftJoin   = "";                                           // Left Join Add String

    if (stristr((string) $sDbOrder, "DropOffEta"))
        $sDbOrder = str_replace("DropOffEta", "DropOffEtaSort", (string) $sDbOrder);

    if (stristr((string) $sDbOrder, "BoardingEta"))
        $sDbOrder = str_replace("BoardingEta", "BoardingEtaSort", (string) $sDbOrder);

    if (stristr((string) $sDbOrder, "ConcludeDate"))
        $sDbOrder = str_replace("ConcludeDate", "ConcludeDateSort", (string) $sDbOrder);

    if ($bStart == true)                                            // Beim Startaufruf ohne Company ID
        $nReederID = 0;

    switch ($sRoleID)
    {
        case CLIENT_PMSC:
            $sWhere = "WHERE c.fk_pmsc = ". $nCompanyID ." ";
            if ($nReederID > 0)
                $sWhere .= "AND c.CompanyID = ". $nReederID ." ";
            break;

        case CLIENT_REEDER:
        case CLIENT_BROKER:
            if ((is_countable($aAccess4) ? count($aAccess4) : 0) > 0)
            {
                $sCompanies = $nCompanyID.",";

                foreach ($aAccess4 AS $aAccess4Entry)
                {
                    $sCompanies .= $aAccess4Entry['fk_client'].", ";
                    $sVessels   .= $aAccess4Entry['fk_vessel'].", ";
                } // foreach

                $sCompanies = substr_replace($sCompanies, "", -2);  // letztes Komma entfernen
                $sVessels = substr_replace($sVessels, "", -2);      // letztes Komma entfernen
                //ProtocN("Contracts: sCompanies", $sCompanies, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: sVessels", $sVessels, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                $sWhere = "WHERE (c.CompanyID = ". $nCompanyID ." OR (c.CompanyID IN (". $sCompanies .") AND cv.fk_vessel IN (". $sVessels ."))) ";
            }
            else
                $sWhere = "WHERE c.CompanyID = ". $nCompanyID ." ";
            break;

        default:
            if ($nReederID > 0)
                $sWhere = "WHERE c.CompanyID = ". $nReederID ." ";
            break;
    } // switch

    $sAddWhere = $sWhere;

    if ($nList == CONTRACTED_VOYAGES)                               // Contracted / Proposed Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " Proposed IS NOT NULL
                        AND Completed IS NULL
                        AND Withdrawn IS NULL
                        AND DeclinedBySo IS NULL
/*                      AND DeclinedByPmsc IS NULL      */
                        AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
                      ";
    }
    elseif ($nList == CONCLUDED_CONTRACTS)                          // Concluded Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " (Withdrawn IS NULL
                        AND DeclinedBySo IS NULL
                        AND DeclinedByPmsc IS NULL
                        AND ConcludedBySo IS NOT NULL
                        AND ConcludedByPmsc IS NOT NULL
                        AND Completed IS NULL)
                     ";
    }
    elseif ($nList == DECLINED_CONTRACTS)                           // Declined Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";

        match ($nCancelFilter) {
            "0" => $sAddWhere .= " (Withdrawn IS NULL
                                AND DeclinedBySo IS NOT NULL)
                              ",
            "1" => $sAddWhere .= " DeclinedByPmsc IS NOT NULL ",
            "2" => $sAddWhere .= " (Withdrawn IS NOT NULL)
                              ",
            "3" => $sAddWhere .= " (Withdrawn IS NOT NULL
                                OR (DeclinedBySo IS NOT NULL OR DeclinedByPmsc IS NOT NULL))
                              ",
            default => $sAddWhere .= " (Withdrawn IS NULL
                                AND DeclinedBySo IS NULL
                                AND DeclinedByPmsc IS NULL
                                AND ConcludedBySo IS NOT NULL
                                AND ConcludedByPmsc IS NOT NULL)
                             ",
        }; // switch

    }
    elseif ($nList == COMPLETED_CONTRACTS)                          // Completed Contracts
    {
        $sAddWhere   .= $sWhere == "" ? " WHERE " : " AND ";
        $sAddWhere   .= "   Completed IS NOT NULL
                            AND f.Storno = 0
                      ";
        $sAddSelect   = " , f.ID                                AS  FinalInvoiceID ";
        $sAddLeftJoin = " LEFT JOIN InvoiceFinal                AS  f   ON  f.ContractRefID     =   c.ID ";
    }
    else                                                            // default
        $sAddWhere .= "";


    if ($sDateFrom != "")
    {
        $sDateFrom = Date2SearchDate($sDateFrom);
        $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')  >= ". $sDateFrom ."";
    }

    if ($sDateTo != "")
    {
        $sDateTo = Date2SearchDate($sDateTo);
        $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')  <= ". $sDateTo ."";
    }

    if ($nSCNo > 0)
        $sAddWhere .= " AND SCNo = ". $nSCNo ."";

    $sAddWhere .= $nCtrWithoutPmsc == 0 ? " AND CtrWithoutPmsc = 0 " : " AND CtrWithoutPmsc = 1 ";

    switch ($nRegFilterId)                                          // Region selektieren
    {
        case WESTAFRICA:                                            // West Africa
            $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
            $sAddWhere .= " c.Westafrica = 1";
            break;

        case INDIANOCEAN:                                           // Indian Ocean
            $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
            $sAddWhere .= " c.IndianOcean = 1";
            break;
    } // switch


//---
//- Daten aus DB lesen
//---
    $sSqlContractDaten = "  SELECT      /*DISTINCT*/
                                        c.ID                                        AS  ID
                                        , c.ContractID                              AS  ContractID
                                        , c.CompanyID                               AS  CompanyID
                                        , lc.Name                                   AS  CompanyName
                                        , c.VesselName                              AS  VesselName
                                        , lv.IMO                                    AS  IMO
                                        , c.fk_pmsc                                 AS  PmscID
                                        , lc2.Name                                  AS  PmscName
                                        , c.ApproveDeclineByPmsc                    AS  ApproveDeclineByPmsc
                                        , c.CtrWithoutPmsc                          AS  CtrWithoutPmsc
                                        , cbd.BoardingPoint                         AS  BoardingPoint
                                        , cbd.DropOffPoint                          AS  DropOffPoint
                                        , DATE_FORMAT(c.Proposed, '%Y%m%d')         AS  Proposed
                                        , DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')  AS  ConcludeDate
                                        , DATE_FORMAT(c.ConcludedBySo, '%Y%m%d')    AS  ConcludeDateSort
                                        , DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')  AS  BoardingEta
                                        , DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')   AS  DropOffEta
                                        , DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')    AS  BoardingEtaSort
                                        , DATE_FORMAT(cbd.DropOffEta, '%Y%m%d')     AS  DropOffEtaSort
                                        ". $sAddSelect ."
                            FROM        Contracts                                   AS  c
                            LEFT JOIN   lov_vessels                                 AS  lv  ON  lv.IMO              = c.IMO
                            LEFT JOIN   lov_clients                                 AS  lc  ON  lc.ID               = c.CompanyID
                            LEFT JOIN   lov_clients                                 AS  lc2 ON  lc2.ID              = c.fk_pmsc
                            LEFT JOIN   client_vessels                              AS  cv  ON  cv.fk_vessel        = lv.ID         AND cv.fk_client = c.CompanyID
                            LEFT JOIN   ContractBoardingDropoff                     AS  cbd ON  cbd.ContractRefID   = c.ID
                            ". $sAddLeftJoin ."

                            ". $sAddWhere ."
                            ORDER BY    ". $sDbOrder ."
                        ;";

    //ProtocN("Contracts: sSqlContractDaten", $sSqlContractDaten, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aListContracts = $db->GetDBAssoc($sSqlContractDaten);
    unset($db);

    return $aListContracts;
} // GetListContracts


//---------------------------------------------------------------------------
//- Name        :   GetListSameContractNo                                   -
//- Descript    :   Daten fuer Contract Listen mit Same Contract No aus     -
//-                     DB lesen                                            -
//- Args        :   (int)    $nList             - Listen Typ                -
//-                 (string) $sRoleID           - Role ID                   -
//-                 (int)    $nCompanyID        - Company ID                -
//-                 (array)  $aAccess4          - Access for                -
//-                 (int)    $nReederID         - Reeder ID                 -
//-                 (int)    $nCancelFilter     - Cancel Filter             -
//-                 (string) $sDateFrom         - Date From                 -
//-                 (string) $sDateTo           - Date To                   -
//-                 (bool)   $bStart            - Startaufruf               -
//-                 (int)    $nCtrWithoutPmsc   - Contr ohne PMSC           -
//-                 (string) $sDbOrder          - Sort Reihenfolge          -
//-                 (int)    $nRegFilterId      - Regionen Filter           -
//- Ret-Values  :   (array)  $aSameContracts    - Contract Daten            -
//- created     :   19.06.2015 - B. Fischer                                 -
//- change      :   12.07.2017 - B. Fischer                                 -
//-                     - $aAccess4 zugefuegt                               -
//-                 29.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc zugefuegt                        -
//-                 26.06.2019 - B. Fischer                                 -
//-                     - $nRegFilterId zugefuegt                           -
//---------------------------------------------------------------------------

function GetListSameContractNo($nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart = false, $nCtrWithoutPmsc = 0, $sDbOrder = "", $nRegFilterId = 0)
{
    $sVessels = null;
    $sWhere = "";
    //DebugArray($aAccess4, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aAccess4", DEBUG_LOGFILE);

    if (stristr((string) $sDbOrder, "DropOffEta"))
        $sDbOrder = str_replace("DropOffEta", "DropOffEtaSort", (string) $sDbOrder);

    if (stristr((string) $sDbOrder, "BoardingEta"))
        $sDbOrder = str_replace("BoardingEta", "BoardingEtaSort", (string) $sDbOrder);

    if ($bStart == true)                                            // Beim Startaufruf ohne Company ID
        $nReederID = 0;

    switch ($sRoleID)
    {
        case CLIENT_PMSC:
            $sWhere = "WHERE c.fk_pmsc = ". $nCompanyID ." ";
            if ($nReederID > 0)
                $sWhere .= "AND c.CompanyID = ". $nReederID ." ";
            break;

        case CLIENT_REEDER:
        case 'ClIENT_BROKER':
            if (count($aAccess4) > 0)
            {
                $sCompanies = $nCompanyID.",";

                foreach ($aAccess4 AS $aAccess4Entry)
                {
                    $sCompanies .= $aAccess4Entry['fk_client'].", ";
                    $sVessels   .= $aAccess4Entry['fk_vessel'].", ";
                } // foreach

                $sCompanies = substr_replace($sCompanies, "", -2);  // letztes Komma entfernen
                $sVessels = substr_replace($sVessels, "", -2);      // letztes Komma entfernen
                //ProtocN("Contracts: sCompanies", $sCompanies, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("Contracts: sVessels", $sVessels, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                $sWhere = "WHERE (c.CompanyID = ". $nCompanyID ." OR (c.CompanyID IN (". $sCompanies .") AND cv.fk_vessel IN (". $sVessels ."))) ";
            }
            else
                $sWhere = " WHERE c.CompanyID = ". $nCompanyID ." ";
            break;

        default:
            if ($nReederID > 0)
                $sWhere = "WHERE c.CompanyID = ". $nReederID ." ";
                break;
    } // switch

    $sAddWhere = $sWhere;

    if ($nList == CONTRACTED_VOYAGES)                               // Contracted / Proposed Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " Proposed IS NOT NULL
                        AND Completed IS NULL
                        AND Withdrawn IS NULL
                        AND DeclinedBySo IS NULL
                        AND DeclinedByPmsc IS NULL
                        AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
                      ";
    }
    elseif ($nList == CONCLUDED_CONTRACTS)                          // Concluded Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " (Withdrawn IS NULL
                        AND DeclinedBySo IS NULL
                        AND DeclinedByPmsc IS NULL
                        AND ConcludedBySo IS NOT NULL
                        AND ConcludedByPmsc IS NOT NULL
                        AND Completed IS NULL)
                     ";
    }
    elseif ($nList == DECLINED_CONTRACTS)                           // Declined Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";

        match ($nCancelFilter) {
            "0" => $sAddWhere .= " (Withdrawn IS NULL
                                AND DeclinedBySo IS NOT NULL)
                              ",
            "1" => $sAddWhere .= " DeclinedByPmsc IS NOT NULL ",
            "2" => $sAddWhere .= " (Withdrawn IS NOT NULL)
                              ",
            "3" => $sAddWhere .= " (Withdrawn IS NOT NULL
                                OR (DeclinedBySo IS NOT NULL OR DeclinedByPmsc IS NOT NULL))
                              ",
            default => $sAddWhere .= " (Withdrawn IS NULL
                                AND DeclinedBySo IS NULL
                                AND DeclinedByPmsc IS NULL
                                AND ConcludedBySo IS NOT NULL
                                AND ConcludedByPmsc IS NOT NULL)
                             ",
        }; // switch

    }
    elseif ($nList == COMPLETED_CONTRACTS)                          // Completed Contracts
    {
        $sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " Completed IS NOT NULL
                      ";
    }
    else                                                            // default
        $sAddWhere .= "";


    if ($sDateFrom != "")
    {
        $sDateFrom = Date2SearchDate($sDateFrom);
        $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')  >= ". $sDateFrom ."";
        //$sAddWhere .= " ((DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')  >= ". $sDateFrom .") OR (cbd.BoardingEta IS NULL)) ";
    }

    if ($sDateTo != "")
    {
        $sDateTo = Date2SearchDate($sDateTo);
        $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')  <= ". $sDateTo ."";
    }


    $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
    $sAddWhere .= $nCtrWithoutPmsc == 0 ? " CtrWithoutPmsc = 0 " : " CtrWithoutPmsc = 1 ";

    switch ($nRegFilterId)                                          // Region selektieren
    {
        case WESTAFRICA:                                            // West Africa
            $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
            $sAddWhere .= " c.Westafrica = 1";
            break;

        case INDIANOCEAN:                                           // Indian Ocean
            $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
            $sAddWhere .= " c.IndianOcean = 1";
            break;
    } // switch

//---
//- Daten aus DB lesen
//---
    $sSqlSCNo = "   SELECT      c.SCNo  AS  SCNo
                                , lv.IMO                                    AS  IMO
                                , lc.Name                                   AS  CompanyName
                                , c.VesselName                              AS  VesselName
                                , c.CtrWithoutPmsc                          AS  CtrWithoutPmsc
                                , c.Westafrica                              AS  WestAfrica
                                , c.IndianOcean                             AS  IndianOcean
                                , cbd.BoardingPoint                         AS  BoardingPoint
                                , cbd.DropOffPoint                          AS  DropOffPoint
                                , cv.Access4CompanyID                       AS  Access4CompanyID
                                , DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')  AS  BoardingEta
                                , DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')   AS  DropOffEta
                                , DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')    AS  BoardingEtaSort
                                , DATE_FORMAT(cbd.DropOffEta, '%Y%m%d')     AS  DropOffEtaSort

                    FROM        Contracts                                   AS  c
                    LEFT JOIN   lov_vessels                                 AS  lv  ON  lv.IMO  = c.IMO
                    LEFT JOIN   lov_clients                                 AS  lc  ON  lc.ID   = c.CompanyID
                    LEFT JOIN   ContractBoardingDropoff                     AS  cbd ON  cbd.ContractRefID   = c.ID
                    LEFT JOIN   client_vessels                              AS  cv  ON  cv.fk_vessel = lv.ID AND cv.fk_client = c.CompanyID
                    ". $sAddWhere ."
                    GROUP BY    c.SCNo, cbd.BoardingPoint, cbd.DropOffPoint, BoardingEta, DropOffEta, lv.IMO,
                                lc.Name, c.VesselName, c.Westafrica, c.IndianOcean, cv.Access4CompanyID
                    ORDER BY    ". $sDbOrder ."
                ;";

    //ProtocN("Contracts: sSqlSCNo", $sSqlSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aSameContracts = $db->GetDBAssoc($sSqlSCNo);
    unset($db);

    return $aSameContracts;
} // GetListSameContractNo


//---------------------------------------------------------------------------
//- Name        :   GetNotExpiredAccessByContractId                         -
//- Descript    :   Lesen eine nicht abgelaufenen Tmp Access Eintrag aus DB -
//- Args        :   (string) $sContractId       - Contract ID               -
//- Ret-Values  :   (string) $sExpirationDate   - Expiration Date           -
//- created     :   19.07.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetNotExpiredAccessByContractId($sContractId)
{
    $sExpirationDate = "";
    $sSql = "   SELECT      DATE_FORMAT(ExpirationDate, '%d.%m.%Y')     AS  Expiration
                FROM        ContractShowLogin
                WHERE       ContractID = '". $sContractId ."'
                            AND DATE_FORMAT(CURRENT_TIMESTAMP, '%Y%m%d') <= DATE_FORMAT(ExpirationDate, '%Y%m%d')
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $sExpirationDate);
    unset($db);

    return $sExpirationDate;
} // GetNotExpiredAccessByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetPmsc                                                 -
//- Descript    :   PMSC aus der Region aus DB lesen                        -
//- Args        :   (int)   $nReederID      - Reeder ID                     -
//-                 (int)   $nWaIoRegion    - Westafrica/Indian Ocean Region-
//- Ret-Values  :   (array)  $aPmsc         - Datenarray aus DB             -
//- created     :   10.09.2014 - B. Fischer                                 -
//- change      :    3.07.2019 - B. Fischer                                 -
//-                     - $nWaIoRegion zugefuegt                            -
//---------------------------------------------------------------------------

function GetPmsc($nReederID, $nWaIoRegion)
{
    $sAddWhere = $nWaIoRegion == WESTAFRICA ? " AND lc.Westafrica = 1 " : ($nWaIoRegion == INDIANOCEAN ? " AND lc.IndianOcean = 1 " : "");

    $sSqlPmsc = "   SELECT      DISTINCT
                                lc.ID                   AS  PmscID
                                , lc.Name               AS  PmscName
                    FROM        lov_clients             AS  lc
                    LEFT JOIN   ReederPmsc              AS  rp  ON rp.PmscID = lc.ID
                    WHERE       rp.Aktiv = 1
                                AND rp.ReederID = ". $nReederID ."
                                ". $sAddWhere ."
                                AND lc.activated IS NOT NULL
                    ORDER BY    PmscName
                ;";
    //ProtocN("Contracts: sSqlPmsc", $sSqlPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aPmsc  = $db->GetDBAssoc($sSqlPmsc);
    unset($db);

    return $aPmsc;
} // GetPmsc()


//---------------------------------------------------------------------------
//- Name        :   GetPricingTerms                                         -
//- Descript    :   Ermitteln der Terms im Pricing Proposal                 -
//- Args        :   (int)   $nPricingId     - Pricing ID                    -
//- Ret-Values  :   (array) $aPricingTerms  - Array mit Pricing Daten       -
//- created     :   24.06.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPricingTerms($nPricingId)
{
    $sSql = "   SELECT      TermsCondition
                            , TermsId1
                            , TermsId2
                            , TermsId3
                            , TermsChanged
                FROM        ContractPricing
                WHERE       ID = ". $nPricingId ."
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aPricingTerms  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPricingTerms;
} // GetPricingTerms()


//---------------------------------------------------------------------------
//- Name        :   GetSameContractIDs                                      -
//- Descript    :   Ermitteln aller zusammenhaengenden Contracts mit der    -
//-                     selben SameContract ID                              -
//- Args        :   (string) $sCoId         - Contract ID                   -
//- Ret-Values  :   (array)  $aSameContr    - Array mit Contract IDs        -
//- created     :   21.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetSameContractIDs($sCoId)
{
    $sSql = "   SELECT      ID
                FROM        Contracts
                WHERE       SCNo = (SELECT SCNo FROM Contracts WHERE ID = ". $sCoId .")
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aSameContr = $db->GetDBAssoc($sSql);
    unset($db);

    return $aSameContr;
} // GetSameContractIDs()


//---------------------------------------------------------------------------
//- Name        :   GetTermCompany                                          -
//- Descript    :   Term Company ermitteln                                  -
//- Args        :   (array)  $aUseContract  - Contract Owner Array          -
//-                 (int)    $nUseCondition - Selektierter Owner            -
//-                 (array)  $aPostData     - POST Daten                    -
//-                 (int)    $nPdKey        - Index                         -
//- Ret-Values  :   (int)    $nTermCompany  - Term Company                  -
//- created     :   26.11.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetTermCompany($aUseContract, $nUseCondition, $aPostData, $nPdKey, $nContractRefId)
{
    $nTermCompany = 0;
    //ProtocN("Contracts: nUseCondition", $nUseCondition, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //ProtocN("Contracts: nPdKey", $nPdKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    switch ($nUseCondition)
    {
        case "2":                                                   // Ship Owner
            if ($nContractRefId > 0)
            {
                $sSql = "SELECT CompanyID FROM Contracts WHERE ID=". $nContractRefId;
                //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                $db     = new db();
                $aDummy = $db->GetSqlValue($sSql, $nTermCompany);
                unset($db);
            }
            else
                $nTermCompany = SecureInput($aPostData['CompanyID']);
            break;

        case "3":                                                   // PMSC
            //$nTermCompany = SecureInput($aPostData['PmscId']);
            $nTermCompany = $nPdKey;
            break;

        default:                                                    // MRQ
            $nTermCompany = 0;
            break;
    } // switch

    return $nTermCompany;
} // GetTermCompany()


//---------------------------------------------------------------------------
//- Name        :   GetTextTemplateText                                     -
//- Descript    :   Auto Insert Text Templates aus DB lesen                 -
//- Args        :   (int)    $nReederId     - Reeder ID                     -
//-                 (int)    $nWestafrica   - Westafrica                    -
//-                 (int)    $nIndianOcean  - Indian Ocean                  -
//- Ret-Values  :   (string) $sText         - Auto Insert Text              -
//- created     :   18.12.2014 - B. Fischer                                 -
//- change      :   20.11.2019 - B. Fischer                                 -
//-                     - $nWestafrica + $nIndianOcean zugefuegt            -
//---------------------------------------------------------------------------

function GetTextTemplateText($nReederId, $nWestafrica, $nIndianOcean)
{
    $sText = "";

    if ($nReederId != "")
    {
        $sWhereAdd = $nWestafrica == 1   ? " AND Westafrica = 1 "  : "";
        $sWhereAdd .= $nIndianOcean == 1 ? " AND IndianOcean = 1 " : "";

        $sSql = "   SELECT      TextTemplate
                    FROM        TextTemplates
                    WHERE       ReederID = ". $nReederId ."
                                AND Aktiv = 1
                                AND AutoNoticebox = 1
                                ". $sWhereAdd ."
                    ORDER BY    LfdNr
                ;";
        //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db     = new db();
        $aText  = $db->GetDBAssoc($sSql);
        unset($db);

        foreach ($aText AS $aTextEntry)
        {
            $sText .= "\n".$aTextEntry['TextTemplate'];
        }
    }

    return $sText;
} // GetTextTemplateText()


//---------------------------------------------------------------------------
//- Name        :   GetTmpContracts                                         -
//- Descript    :   Temp Contracts aus DB lesen                             -
//- Args        :   (string) $sRoleID           - Role ID                   -
//-                 (int)    $nCompanyID        - Company ID                -
//-                 (int)    $nReederID         - Reeder ID                 -
//-                 (int)    $nCancelFilter     - Cancel Filter             -
//-                 (string) $sDateFrom         - Date From Filter          -
//-                 (string) $sDateTo           - Date To Filter            -
//-                 (bool)   $bStart            - Start Flag                -
//-                 (string) $sDbOrder          - DB Order                  -
//-                 (int)    $nTmpContractId    - Tmp Contract ID           -
//- Ret-Values  :   (array)  $aTmpContracts     - Tmp Contract Daten array  -
//- created     :   10.02.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetTmpContracts($sRoleID, $nCompanyID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder, $nTmpContractId = 0)
{
    $sWhere = "";

    if ($bStart == true)                                            // Beim Startaufruf ohne Company ID
        $nReederID = 0;

    switch ($sRoleID)
    {
        case CLIENT_REEDER:
        case 'ClIENT_BROKER':
            $sWhere = "WHERE c.CompanyID = ". $nCompanyID ." ";
            break;

        default:
            if ($nReederID > 0)
                $sWhere = "WHERE c.CompanyID = ". $nReederID ." ";
            break;
    } // switch

    $sAddWhere = $sWhere;
    $sAddWhere .= "";

    if ($sDateFrom != "")
    {
        $sDateFrom = Date2SearchDate($sDateFrom);
        $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " DATE_FORMAT(c.BoardingEta, '%Y%m%d')    >= ". $sDateFrom ."";
    }

    if ($sDateTo != "")
    {
        $sDateTo = Date2SearchDate($sDateTo);
        $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
        $sAddWhere .= " DATE_FORMAT(c.BoardingEta, '%Y%m%d')    <= ". $sDateTo ."";
    }

    $sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
    $sAddWhere .= " c.Aktiv = 1 ";

    if ($nTmpContractId > 0)
        $sAddWhere .= " AND c.ID = ". $nTmpContractId ." ";


//---
//- Daten aus DB lesen
//---
    $sSqlContractDaten = "  SELECT      c.*
                                        , lc.Name                                   AS  CompanyName
                                        , lco.flag                                  AS  Flagge
                                        , lco.country                               AS  FlagCountry

                                        , DATE_FORMAT(c.BoardingEta, '%d.%m.%Y')    AS  BoardingEta
                                        , DATE_FORMAT(c.BoardingEta, '%H:%i')       AS  BoardingTime
                                        , DATE_FORMAT(c.BoardingEta, '%Y%m%d')      AS  BoardingEtaSort
                                        , DATE_FORMAT(c.DropOffEta, '%d.%m.%Y')     AS  DropOffEta
                                        , DATE_FORMAT(c.DropOffEta, '%H:%i')        AS  DropOffTime
                                        , DATE_FORMAT(c.DropOffEta, '%Y%m%d')       AS  DropOffEtaSort
                            FROM        TmpContracts                                AS  c
                            LEFT JOIN   lov_clients                                 AS  lc  ON  lc.ID           = c.CompanyID
                            LEFT JOIN   lov_countries                               AS  lco ON  lco.ID          = c.FlagID
                            ". $sAddWhere ."
                            ORDER BY    c.ID DESC
                            ;";
    //ProtocN("Contracts: sSqlContractDaten", $sSqlContractDaten, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aTmpContracts  = $db->GetDBAssoc($sSqlContractDaten);
    unset($db);

    return $aTmpContracts;
} // GetTmpContracts()


//---------------------------------------------------------------------------
//- Name        :   GetTmpPmsc                                              -
//- Descript    :   Auslesen der Temp PMSC zu diesem Contract               -
//- Args        :   (int) $nTmpContractId   - Temp Contract ID              -
//- Ret-Values  :   (array)  $aPmsc         - Temp PMSC Datenarray          -
//- created     :   10.02.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetTmpPmsc($nTmpContractId)
{
    $sSql = "   SELECT      *
                FROM        TmpContractPmsc
                WHERE       TmpContractID = ". $nTmpContractId ."
                            AND Aktiv = 1
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aPmsc  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPmsc;
} // GetTmpPmsc()


//---------------------------------------------------------------------------
//- Name        :   GetTmpViaPorts                                          -
//- Descript    :   Auslesen der Temp Via Ports zu diesem Contract          -
//- Args        :   (int) $nTmpContractId   - Temp Contract ID              -
//- Ret-Values  :   (array)  $aViaPorts     - Temp Via Ports Datenarray     -
//- created     :   10.02.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetTmpViaPorts($nTmpContractId)
{
    $sSql = "   SELECT      ID
                            , TmpContractID
                            , ViaLfdNr
                            , ViaPort
                            , DATE_FORMAT(Eta, '%d.%m.%Y')  AS  Eta
                            , DATE_FORMAT(Etd, '%d.%m.%Y')  AS  Etd

                FROM        TmpContractVia
                WHERE       TmpContractID = ". $nTmpContractId ."
                            AND Aktiv = 1
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aViaPorts  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aViaPorts;
} // GetTmpViaPorts()


//---------------------------------------------------------------------------
//- Name        :   GetUsedContractTerms                                    -
//- Descript    :   Ermitteln der Terms im Contract                         -
//- Args        :   (int)   $nContractRefId     - Contract Ref ID           -
//- Ret-Values  :   (array) $aContractTerms     - Array mit Contract Daten  -
//- created     :   24.06.2014 - B. Fischer                                 -
//- change      :   28.06.2019 - B. Fischer                                 -
//-                     - PmscTermsID eingebunden                           -
//---------------------------------------------------------------------------

function GetUsedContractTerms($nContractRefId)
{
    $sSql = "   SELECT      UseCondition
                            , MrqTermsID1
                            , MrqTermsID2
                            , MrqTermsID3
                            , PmscTermsId
                FROM        Contracts
                WHERE       ID = ". $nContractRefId ."
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aContractTerms = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractTerms;
} // GetUsedContractTerms()


//---------------------------------------------------------------------------
//- Name        :   GetViaPorts                                             -
//- Descript    :   Auslesen der Via Ports zu diesem Contract               -
//- Args        :   (int) $nContractRefId   - Contract ID                   -
//- Ret-Values  :   (array)  $aViaPorts     - Via Ports Datenarray          -
//- created     :   13.12.2012 - B. Fischer                                 -
//- change      :   15.07.2013 - B. Fischer                                 -
//-                     - ApxEta  zugefuegt                                 -
//---------------------------------------------------------------------------

function GetViaPorts($nContractRefId)
{
    $sSql = "   SELECT        Port
                            , DATE_FORMAT(Eta, '%d.%m.%Y')          AS  Eta
                            , DATE_FORMAT(Etd, '%d.%m.%Y')          AS  Etd
                            , ViaLfdNr
                FROM        ContractViaPorts
                WHERE       ContractRefID = ". $nContractRefId ."
                ORDER BY    ViaLfdNr
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aViaPorts  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aViaPorts;
} // GetViaPorts()


//---------------------------------------------------------------------------
//- Name        :   ListContracts                                           -
//- Descript    :   Auflisten der Contracts                                 -
//- Args        :   (array)  $aBerechtigung - Berechtigungsarray            -
//-                 (int)    $nBerID        - Berechtigungs ID              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sName         - Name der HTML Page/Funktion...-
//-                 (string) $sOriginalFile - Original Dateiname            -
//-                 (int)    $nList         - Listenart                     -
//-                 (int)    $nCompanyID    - Company ID                    -
//-                 (array)  $aAccess4      - Access for                    -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nCancelFilter - Cancelfilter                  -
//-                 (string) $sDateFrom     - Datum von                     -
//-                 (string) $sDateTo       - Datum bis                     -
//-                 (bool)   $bStart        - Startaufruf                   -
//-                 (string) $sDbOrder      - Sortierfolge                  -
//-                 (int)    $nSCNo         - Same Contract No              -
//-                 (int)    $nBack2Report  - Back to Report                -
//-                 (int)    $nCtrWithoutPmsc - Contr ohne PMSC             -
//-                 (int)    $nRegFilterId  - Regionen Filter               -
//- Ret-Values  :   keine (void)                                            -
//- created     :   27.12.2012 - B. Fischer                                 -
//- change      :    7.03.2013 - B. Fischer                                 -
//-                     - $nReeder ID zugefuegt                             -
//-                 29.04.2013 - B. Fischer                                 -
//-                     - case Status -GetContractStatus() eingebunden      -
//-                 22.05.2013 - B. Fischer                                 -
//-                     - $nCancelFilter + Filter Dropdown zugefuegt        -
//-                 10.07.2013 - B. Fischer                                 -
//-                     - GetListContracts()        eingebunden             -
//-                     - Tabellenspalte View zugefuegt.                    -
//-                     - GetContractLastActionSeenStatus() eingebunden     -
//-                 19.07.2013 - B. Fischer                                 -
//-                     - Tabelle um GrantedAccess erweitert                -
//-                     - GetNotExpiredAccessByContractId() eingebunden     -
//-                 29.10.2013 - B. Fischer                                 -
//-                     - case "Do" zugefuegt                               -
//-                 12.11.2013 - B. Fischer                                 -
//-                     - JS:OpenContract() mit CancelFilter                -
//-                 15.01.2014 - B. Fischer                                 -
//-                     - Status bei Decline durch PMSC farbl. markiert     -
//-                 16.01.2014 - B. Fischer                                 -
//-                     - MRQ / So / Pmsc mit unterschiedlichen Tabellen    -
//-                     - case "ApproveDeclineByPmsc" zugefuegt             -
//-                 19.06.2014 - B. Fischer                                 -
//-                     - $sDateFrom + $sDateTo zugefuegt                   -
//-                 10.09.2014 - B. Fischer                                 -
//-                     - OwnHtmlTabHeader() eingebunden                    -
//-                 19.06.2015 - B. Fischer                                 -
//-                     - ShowListSameContractNoList() eingebunden          -
//-                     - $nSCNo zugefuegt                                  -
//-                 25.06.2015 - B. Fischer                                 -
//-                     - $nBack2Report zugefuegt                           -
//-                 11.05.2017 - B. Fischer                                 -
//-                     - CONCLUDED_CONTRACTS mit anderen TabSpalten        -
//-                 12.07.2017 - B. Fischer                                 -
//-                     - $aAccess4 zugefuegt                               -
//-                 29.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc zugefuegt                        -
//-                 28.02.2018 - B. Fischer                                 -
//-                     - Invoices in Tabelle (Completed) eingefuegt        -
//-                     - case "Invoices" zugefuegt                         -
//-                     - MyGetInvoiceFilename() eingebunden                -
//-                 31.07.2018 - B. Fischer                                 -
//-                     - Button uncomplete unter DO eingebunden            -
//-                 26.06.2019 - B. Fischer                                 -
//-                     - $nRegFilterId zugefuegt                           -
//---------------------------------------------------------------------------

function ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nList, $nCompanyID, $aAccess4, $sRoleID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder, $nSCNo, $nBack2Report, $nCtrWithoutPmsc, $nRegFilterId)
{
    global $nPostCurrency;                                          // Currency Nachkommastellen
    global $bBetaRelease;                                           // BetaRelease
    $nCols   = 12;                                                  // Tabspalten
    $nDefIdx = 1;                                                   // Default Index
    $nZeile = 0;

//  ProtocN("Contracts: nSCNo", $nSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: nCtrWithoutPmsc", $nCtrWithoutPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($sRoleID == CLIENT_PMSC)                                    // PMSC Liste
    {
        if ($nList == COMPLETED_CONTRACTS)                          // Completed Contracts
        {
            $aColumnheader  = ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Entry Point", "Entry ETA", "Exit Point", "Exit ETA", "Status", "Invoices", "Granted access<br>expiration date", "Last action", ""];
            $aDbFields      = ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status", "FinalInvoiceID", "GrantedAccess", "LastAction", "Do"];
        }
        else
        {
            $aColumnheader  = ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Entry Point", "Entry ETA", "Exit Point", "Exit ETA", "Status", "Granted access<br>expiration date", "Last action", ""];
            $aDbFields      = ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status", "GrantedAccess", "LastAction", "Do"];
        }
        $aListContracts = GetListContracts($nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $nSCNo, $bStart, 0, $sDbOrder, $nRegFilterId);
    }
    else                                                            // ShipManager oder MRQ
    {
        if ((($nList == PROPOSED_CONTRACTS) ||                      // Proposed Contracts
            ($nList == DECLINED_CONTRACTS)) &&                      // Declined Contracts
            ($nSCNo == 0))                                          // Keine Same Contracts
        {
            //ProtocN("Contracts: list if $nSCNo", $nSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ShowListSameContractNoList($nMenuID, $nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder, $nBack2Report, 0, $nRegFilterId);  // Same Contracts Liste
            return;                                                 // zurueck
        }
        else                                                        // Contracte auflisten
        {
            //ProtocN("Contracts: list else nSCNo", $nSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $aListContracts = GetListContracts($nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $nSCNo, $bStart, 0, $sDbOrder, $nRegFilterId);

            if ($nList == CONCLUDED_CONTRACTS)                      // Concluded Contracts
            {
                $aColumnheader  = ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Entry Point", "Entry ETA", "Exit Point", "Exit ETA", "Concluded", "Price", "Proposals", "Granted access<br>expiration date", "Last action", ""];
                $aDbFields      = ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "ConcludeDate", "Price", "Proposals", "GrantedAccess", "LastAction", "Do"];
            }
            elseif  ($nList == COMPLETED_CONTRACTS)                 // Completed Contracts
            {
                $aColumnheader  = ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Entry Point", "Entry ETA", "Exit Point", "Exit ETA", "Status", "Proposals", "Invoices", "Granted access<br>expiration date", "Last action", ""];
                $aDbFields      = ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status", "Proposals", "FinalInvoiceID", "GrantedAccess", "LastAction", "Do"];
            }
            else                                                    // Proposed Contracts
            {
                $aColumnheader  = ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Entry Point", "Entry ETA", "Exit Point", "Exit ETA", "Status", "Price", "Proposals", "Granted access<br>expiration date", "Last action", ""];
                $aDbFields      = ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status", "Price", "Proposals", "GrantedAccess", "LastAction", "Do"];
            }
        }
    }

    //DebugArray($aListContracts, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aListContract", DEBUG_LOGFILE);    // Debugausgabe des Arrays

    HtmlTrOpen();
    echo "<TD colspan='". $nCols ."'>\n";
    OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", "&SCNo=". $nSCNo ."", true, false, false, [], 100, $nCols);


//---
//- Daten anzeigen
//---
    if ((is_countable($aListContracts) ? count($aListContracts) : 0) > 0)
    {
        foreach($aListContracts AS $aDbEntry)
        {
            HtmlTrOpen();

            foreach ($aDbFields AS $sFn)
            {
                if ($aDbEntry['CtrWithoutPmsc'] == 1)               // Es werden hier keine Contracte ohne PMSC angezeigt
                    continue;                                       //  also... uebergehen

                $nId            = $aDbEntry['ContractID'];          // Contract ID
                $nContrRefId    = $aDbEntry['ID'];                  // Contract Ref ID
                $nTotal         = 0;
                $sStyle2        = "";
                $sCssClass      = "norm_text";                      // Default Class
                $sStatus        = GetContractStatus($nContrRefId);  // Contract Status ermitteln
                $aPricings      = GetAnzPricingDetails($nContrRefId);   // Pricings ermitteln

                //ProtocN("Contracts: list if sStatus", $sStatus, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($nZeile % 2 == 0)
                    $sStyleFirst = "background-color:Gainsboro;";
                else
                    $sStyleFirst = "background-color: #FFFFFF; ";

                $sFn != "" ? $sText = $aDbEntry[$sFn] : "";

                switch ($sFn)                                       // Auswerten den Feldnamens
                {
                    case "ApproveDeclineByPmsc":
                        if ($sStatus == "declined by PMSC")
                        {
                            if ($sText == 1)
                                $sText = "<img src='images/ok.jpg' border=0>";
                            else
                            {
                                $sChk = $sText == 1 ? "checked" : '';
                                $sText = "<input type='checkbox' name='". $sFn ."' value='". $nContrRefId ."' ". $sChk ." onclick=\"javascript:SetApproveByPmsc('". $nMenuID ."', '". $nContrRefId ."', '". $nId ."', '". $nList ."', '". $nCancelFilter ."');\">\n";
                            }
                            $sStyle2 = "text-align:center;";
                        }
                        else
                            $sText = "&nbsp;";
                        break;

                    case "ContractID":
                        if ($_SESSION['TmpShow'] == 0)
                            $sText = "<input type='button' value='". $nId ."' class='button_small' style='width:170px' onclick=\"javascript:OpenContract('". $nMenuID ."', '". $nId ."', '". $nList ."', '". $nCancelFilter ."', '". $sDbOrder ."', '". $nSCNo ."', '". $sDateFrom ."', '". $sDateTo ."', '". $nBack2Report ."');\">\n";
                        else
                            $sText = $nId;
                        break;

                    case "Do":
                        if ($sStatus == "concluded")
                        {
if ($bBetaRelease == true)
                            $sText = "<input type='button' value='Cancel' class='button_small' style='background-color:#DCDCDC;color:#000000;' onclick=\"javascript:CancelContract('". $nMenuID ."', '". $nContrRefId ."', '". $nId ."', '". $nList ."');\">\n";
                        }

                        if (($sStatus == "completed") &&
                            ($sRoleID == CLIENT_MRQ))
                        {
                            $sText = "<input type='button' value='Uncomplete' class='button_small' style='background-color:#DCDCDC;color:#000000;' onclick=\"javascript:UncompleteContract('". $nMenuID ."', '". $nContrRefId ."', '". $nId ."', '". $nList ."', '". $nReederID ."');\">\n";
                        }
                        break;

                    case "GrantedAccess":
                        $sText = GetNotExpiredAccessByContractId($nId);
                        break;

                    case "FinalInvoiceID":
                        if ($sText > 0)
                        {
                            $aInvFileNames = MyGetInvoiceFilename($sText, $nContrRefId);
                            //DebugArray($aInvFileNames, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aInvFileNames", DEBUG_LOGFILE); // Debugausgabe des Arrays
                            $sText = "<input type='button' value='View Invoice' class='button_small' style='width:90px' onclick=\"javascript:ViewInvoices('". $nMenuID ."', '". $sRoleID ."',  '". $sText ."', '". $nContrRefId ."', '". $aInvFileNames[$nDefIdx]['FilenameSo'] ."', '". $aInvFileNames[$nDefIdx]['FilenamePmsc'] ."', '". $aInvFileNames[$nDefIdx]['FilenameMrq'] ."');\">\n";
                        }
                        break;

                    case "LastAction":
                        $nAnzUnseen = GetContractLastActionSeenStatus($sRoleID, $nContrRefId);
                        $sLastActionButtonColor = $nAnzUnseen > 0 ? "background-color:#FF0000;color:#FFFFFF;" : "background-color:#DCDCDC;color:#000000;";
                        $sStyle2 = "text-align:center;";
                        if ($_SESSION['TmpShow'] == 0)
                            $sText = "<input type='button' value='View' class='button_small' style='". $sLastActionButtonColor ."' onclick=\"javascript:OpenContractLastAction('". $nMenuID ."', '". $nContrRefId ."', '". $nList ."', '". $nCancelFilter ."', '". $nBack2Report ."');\">\n";
                        break;

                    case "Price":
                        $sText = (is_countable($aPricings) ? count($aPricings) : 0) > 0 ? myNumberFormat(GetBestPrice(0, $nContrRefId), $nPostCurrency) : "";
                        $sStyle2 = "text-align:right;";
                        break;

                    case "Proposals":
                        if ((is_countable($aPricings) ? count($aPricings) : 0) == 0)
                            $sText = "";
                        elseif ((is_countable($aPricings) ? count($aPricings) : 0) == 1)
                            $sText = is_countable($aPricings) ? count($aPricings) : 0;
                        else
                        {
                            $aPricingSum[$nContrRefId] = GetAllPricingsByContractRefId($nContrRefId);
                            //DebugArray($aPricingSum[$nContrRefId], "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aPricingSum", DEBUG_LOGFILE);   // Debugausgabe des Arrays

                            echo "<script type='text/javascript'> var aPricingSum = ". json_encode($aPricingSum, JSON_THROW_ON_ERROR) ."; </script>";
                            $sText = "<input type='button' value='". (is_countable($aPricings) ? count($aPricings) : 0) ."' class='button_small' style='width:30px' onclick=\"javascript:ListPricings(aPricingSum, '". (is_countable($aPricingSum[$nContrRefId]) ? count($aPricingSum[$nContrRefId]) : 0) ."', '". $nContrRefId ."');\">\n";
                        }

                        $sStyle2 = "text-align:center;";
                        break;

                    case "Status":
                        if ($sStatus == "declined by PMSC")
                            $sCssClass = "text_bold_rot";
                            //$sStyle2 = "color:#FF00000;";
                        $sText = $sStatus;
                        break;

                    default:                                        // Alles andere default
                        $sStyle2 = "";
                        break;
                } // switch

                $sStyle = $sStyleFirst . $sStyle2;
                HtmlMakeLabel($sText, $sCssClass, $sStyle);
            } // foreach

            HtmlTrClose();
            $nZeile++;                                              // Zeilenzaehler erhoehen
        } // foraech
    }
    HtmlTabHeaderFoot();                                            // Tabelle schliessen
} // ListContracts()


//---------------------------------------------------------------------------
//- Name        :   LockContract                                            -
//- Descript    :   Lock der TimeSheet setzen + Rechnung ausloesen          -
//- Args        :   (array)  $aPostData     - POST Daten                    -
//- Ret-Values  :   (string) $sMsg          - Message                       -
//- created     :   25.10.2013 - B. Fischer                                 -
//- change      :   12.11.2013 - B. Fischer                                 -
//-                     - LastAction Eintrag fuer Erzeugen der Final Inv    -
//-                 19.09.2014 - B. Fischer                                 -
//-                     - nDefIdx nach SortAssocArrayByMultipleKeys ist     -
//-                             0 und nicht 1 (Berechnung korrigiert)       -
//-                  5.11.2014 - B. Fischer                                 -
//-                     - Erzeugen der Final Invoice hier herausgenommen    -
//-                         Jetzt in FinalInvoiceAdd (aus Timesheet)        -
//-                 10.11.2014 - B. Fischer                                 -
//-                     - Lock schreiben in DB in TimeSheet verlegt         -
//---------------------------------------------------------------------------

function LockContract($aPostData, $nFix = 0)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    global $aTsType;

    $sMsg = "";                                                     // Messagestring

    return $sMsg;
} // LockContract()


//---------------------------------------------------------------------------
//- Name        :   LockFixContract                                         -
//- Descript    :   Lock des Contracts + Rechnung ausloesen (Kein Timesheet -
//-                     vorhanden, weil Festpreis                           -
//- Args        :   (array)  $aPostData     - POST Daten                    -
//- Ret-Values  :   (string) $sMsg          - Message                       -
//- created     :   21.01.2014 - B. Fischer                                 -
//- change      :
//---------------------------------------------------------------------------

function LockFixContract($aPostData)
{
    $sMsg = null;
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    global $aTsType;

    //ProtocN("Contracts: LockFixContract", "", false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $nContractRefId = SecureInput($aPostData['cDbId']);
    $sPortOrigin = SecureInput($aPostData['PortOrigin']);
    $sPortDestination = SecureInput($aPostData['PortDestination']);

    $sSql = "INSERT INTO    ContractTimeSheets
                            (
                                ContractRefID
                                , TsFrom
                                , TsTo
                                , UserID
                                , TsLock
                            )
                    VALUES
                            (
                                ". $nContractRefId ."
                                , '". $sPortOrigin ."'
                                , '". $sPortDestination ."'
                                , ". $_SESSION['myid'] ."
                                , CURRENT_TIMESTAMP
                            )
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSql);
        unset($db);

    }

    return $sMsg;
} // LockFixContract()


//---------------------------------------------------------------------------
//- Name        :   MakeAutoVesselSelect                                    -
//- Descript    :   Autosuggest-Felder fuer Vessel Names                    -
//- Args        :   (int)    $nKey      - Key                               -
//-                 (string) $sName     - Feld Name / Id                    -
//-                 (string) $sValue    - Wert                              -
//-                 (bool)   $bReadOnly - Nur lesen                         -
//-                 (int)    $nTabIndex - Tab Index                         -
//- Ret-Values  :   keine (void)                                            -
//- created     :    4.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function MakeAutoVesselSelect($nKey, $sName, $sValue, $bReadOnly = true, $nTabIndex = 0)
{
$sValueClass = null;
    $sTabindex = null;
    //  ProtocN("Contracts: nKey", $nKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: sName", $sName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: sValue", $sValue, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: bReadOnly", $bReadOnly, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $bReadOnly == true ? $sReadOnly     = "readonly='readonly'"     : $sReadOnly = "";
    $bReadOnly == true ? $sValueClass   .= " background_inactive"   : "";

    if (($nTabIndex > 0) && ($bReadOnly == false))
        $sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

    echo "<TD class='ohne_rahmen'>\n";
    echo "<DIV class='inputdiv'>\n";
    echo "<input class='". $sValueClass ."' style='width:130px;' ". $sReadOnly ." type='text' id='". $sName ."' name='". $sName ."' value='". $sValue ."' maxlength='7' title='". $sValue ."' ". $sTabindex ." autocomplete='off' onkeyup=\"ajax_showOptions(this, 'VesselInContract', event, 'data', ajax_call_back);\" >\n";
    echo '</DIV>';
    echo '</TD>';
} // MakeAutoVesselSelect()


//---------------------------------------------------------------------------
//- Name        :   MyGetInvoiceFilename                                    -
//- Descript    :   PDF Filenamen der Invoice aus DB lesen                  -
//- Args        :   (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Ref ID           -
//- Ret-Values  :   (array)  $aInvFileNames     - Filename der PDF Datei    -
//- created     :   28.02.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function MyGetInvoiceFilename($nInvoiceId, $nContractRefId)
{
    $sSql = "   SELECT      FilenameSo
                            , FilenamePmsc
                            , FilenameMrq
                FROM        InvoiceFinal
                WHERE       ID = ". $nInvoiceId ."
                AND ContractRefID = ". $nContractRefId ."
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aInvFileNames  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aInvFileNames;
} // MyGetInvoiceFilename()


//---------------------------------------------------------------------------
//- Name        :   OwnHtmlBody                                             -
//- Descript    :   HTML Body erzeugen                                      -
//-                                                                         -
//-             ACHTUNG. Aufgrund der vielen speziellen Besonderheiten      -
//-                         kann nicht auf die LIB Funktion zurueck-        -
//-                         gegriffen werden, sondern gibt es hier die      -
//-                         eigene Version                                  -
//-                                                                         -
//- Args        :   (array)  $aBerechtigung - Berechtigungsarray            -
//-                 (int)    $nBerID        - Berechtigungs ID              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sRoleID       - Client Role                   -
//-                 (string) $sName         - Name der HTML Page/Funktion...-
//-                 (string) $sTitle        - HTML Seitentitel              -
//-                 (bool)   $sMode         - Bearbeitungsmodus             -
//-                 (int)    $nList         - Listenart                     -
//-                 (string) $sCoId         - Contract ID                   -
//-                 (string) $sOriginalFile - Original Dateiname            -
//-                 (string) $sHelpFile     - Hilfetext Dateiname           -
//-                 (string) $sMsg          - Message (optional)            -
//-                 (string) $sBodyFunction - Funktion, mit BODY aufgerufen -
//-                 (string) $sBodyJSFileName - Body JS File                -
//-                 (bool)   $bBack         - Back stage                    -
//-                 (bool)   $bPricing      - Pricing Button an/aus         -
//- Ret-Values  :   keine (void)                                            -
//- created     :   30.11.2012 - B. Fischer                                 -
//- change      :    6.12.2012 - B. Fischer                                 -
//-                     - Unterschiedliche Buttons je RoleId                -
//-                 20.12.2012 - B. Fischer                                 -
//-                     - Cancel Button bei Edit eingebunden                -
//-                 27.12.2012 - B. Fischer                                 -
//-                     - $bBack zugefuegt                                  -
//-                 18.01.2013 - B. Fischer                                 -
//-                     - $bPricing zugefuegt (MRQ bekommt Button erst auf  -
//-                         der Contract Daten Seite                        -
//-                  7.03.2013 - B. Fischer                                 -
//-                     - Button Pricing Details aus Header entfernt        -
//-                  8.03.2013 - B. Fischer                                 -
//-                     - $sBodyJSFileName zugefuegt                        -
//-                 10.07.2013 - B. Fischer                                 -
//-                     - Save/Send mit JS:ContractSaveSend()               -
//-                 18.07.2013 - B. Fischer                                 -
//-                     - $_SESSION['TmpShow']  eingebunden                 -
//-                 26.07.2013 - B. Fischer                                 -
//-                     - Button Timezones zugefuegt                        -
//-                 24.09.2013 - B. Fischer                                 -
//-                     - Button MissionFolder zugefuegt                    -
//-                  2.10.2013 - B. Fischer                                 -
//-                     - Separate Helpfiles je Role                        -
//-                 12.11.2013 - B. Fischer                                 -
//-                     - JS:ProposeContract()  eingebunden                 -
//-                     - JS:ContractClose() mit CancelFilter               -
//-                     - Button Timezones auskommentiert                   -
//-                 28.01.2014 - B. Fischer                                 -
//-                     - Temp access Button in Gelb wenn Tmp Access vorh.  -
//-                 12.03.2014 - B. Fischer                                 -
//-                     - Mission Folder Button in Gruen, wenn MF vorhanden -
//-                 24.03.2014 - B. Fischer                                 -
//-                     - Button Post Reports zugefuegt. Gruen wenn RP vorh.-
//-                 25.03.2014 - B. Fischer                                 -
//-                     - GetPersonalContact()  eingebunden                 -
//-                 11.04.2014 - B. Fischer                                 -
//-                     - Button 'Admin Set Help' eingebunden               -
//-                 10.09.2014 - B. Fischer                                 -
//-                     - DbOrder in ConctractClose() eingebunden           -
//-                 20.10.2014 - B. Fischer                                 -
//-                     - $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt         -
//-                 10.06.2014 - B. Fischer                                 -
//-                     - Print auch bei Completed Contracts                -
//-                 17.06.2015 - B. Fischer                                 -
//-                     - Edit Button fuer MRQ freigegeben                  -
//-                 19.06.2015 - B. Fischer                                 -
//-                     - $aTmpArg['SCNo'] fuer Back/Close abfragen         -
//-                  4.01.2016 - B. Fischer                                 -
//-                     - JS:ContractBack2Menu() eingebunden                -
//-                 27.04.2017 - B. Fischer                                 -
//-                     - Buttons bei Tmp Access nicht anzeigen             -
//-                 29.01.2018 - B. Fischer                                 -
//-                     - $aTmpArg['OldList'] eingebunden                   -
//-                 26.04.2018 - B. Fischer                                 -
//-                     - JS:ChangeGuardconContact() eingebunden            -
//-                 18.06.2018 - B. Fischer                                 -
//-                     - Change Guardcon Button nur Reeder + MRQ           -
//-                  1.07.2019 - B. Fischer                                 -
//-                     - $aTmpArg['WaIoRegion'] eingebunden                -
//-                 10.07.2019 - B. Fischer                                 -
//-                     - WA / IO Buttons zentriert                         -
//-                 27.08.2019 - B. Fischer                                 -
//-                     - $sWaText zugefuegt                                -
//-                 23.09.2019 - B. Fischer                                 -
//-                     - Disclaimer Text ausgetauscht                      -
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sRoleID, $sName, $sTitle, $sMode, $nList, $sCoId, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sBodyFunction = "", $sBodyJSFileName = "", $bBack = true, $bPricing = false, $aTmpArg = [])
{
    $nTabPlus = null;
    $nDefIdx = null;
    global $sBgColor;
    global $sBgColor2;
    global $bMrqHelp;
    global $bPmscHelp;
    global $bSmHelp;

    //DebugArray($aTmpArg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTmpArg", DEBUG_LOGFILE); // Debugausgabe des Arrays
    //ProtocN("Contracts: aTmpArg['SCNo']", $aTmpArg['SCNo'], true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if (strlen((string) $sBgColor) < 7)
        $sBgColor = "#FFFFFF";

    if ($sBodyFunction == "")
    {
        if ($sBgColor2 != "")
            echo "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
        else
            echo "<body style='background-color:". $sBgColor .";'>\n";
    }
    else
        echo $sBodyFunction;

    if ($sBodyJSFileName != "")
        echo "<script type=text/javascript src=jscript/". $sBodyJSFileName .".js></script>\n";

    echo "<form id='data' name='data' method=post action=". $sOriginalFile .">\n";



//---
//- Region Auswahl/Anzeige
//---
    //ProtocN("Contracts: aTmpArg['WaIoRegion']", $aTmpArg['WaIoRegion'], true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($nList == NEW_VOYAGE)                                       // Nur bei New Transit
    {
        switch ($aTmpArg['WaIoRegion'])                             // WaIoRegion auswerten
        {
            case WESTAFRICA:                                        // West africa
                $sRegLineClassWA = "ContrRegLineSel or";            // Css Class fuer Westafrica festlegen
                $sRegLineClassIO = "ContrRegLineOff or";            // Css Class fuer Indian Ocean festlegen
                $sJs = "";                                          // Javascript loeschen
                $sType = "Text";                                    // Feldtyp festlegen (Text)
                $bShowWA = true;                                    // Show Westafrica Button ON
                $bShowIO = false;                                   // Show Indian Ocean Button OFF
                $bShowDC = false;                                   // Disclaimer Text OFF
                $nTabPlus = 1;                                      // Tab zaehlen
                $sButtonLabel = "";                                 // Test vor Buttons
                break;

            case INDIANOCEAN:                                       // Indian Ocean
                $sRegLineClassWA = "ContrRegLineOff or";            // Css Class fuer Westafrica festlegen
                $sRegLineClassIO = "ContrRegLineSel or";            // Css Class fuer Indian Ocean festlegen
                $sJs = "";                                          // Javascript loeschen
                $sType = "Text";                                    // Feldtyp festlegen (Text)
                $bShowWA = false;                                   // Show Westafrica Button OFF
                $bShowIO = true;                                    // Show Indian Ocean Button ON
                $bShowDC = false;                                   // Disclaimer Text OFF
                $nTabPlus = 1;                                      // Tab zaehlen
                $sButtonLabel = "";                                 // Test vor Buttons
                break;

            default:                                                // Keine Auswahl getroffen
                $sRegLineClassWA = "ContrRegLine or";               // Css Class fuer Westafrica festlegen
                $sRegLineClassIO = "ContrRegLine or";               // Css Class fuer Indian Ocean festlegen
                $sJs = "onmouseover=\"ContrRegLineMouseOver(this);\" onmouseout=\"ContrRegLineMouseOut(this);\" onclick=\"javascript:SetWaIoRegion(this, '". $nMenuID ."', '". $nList ."');\"";
                $sType = "button";                                  // Feldtyp festlegen (Button)
                $bShowWA = true;                                    // Show Westafrica Button ON
                $bShowIO = true;                                    // Show Westafrica Button ON
                $bShowDC = true;                                    // Disclaimer Text ON
                $sButtonLabel = "Please choose the region: ";       // Test vor Buttons
                break;
        } // switch

        echo "<TABLE style='width:100%;border:solid 0px;'>\n";      // Neue Tabelle
        HtmlTrOpen();                                               // TR Oeffnen
        HtmlEmptyTabColums(6);                                      // Tabs formatieren
        HtmlMakeLabel($sButtonLabel, "text_label or", "text-align:right;", 2);

        if ($bShowWA == true)
            HtmlMakeInputField("SelWestafrica",  $sType, $sRegLineClassWA, "Westafrica",     true, "", "", $sJs, 1, "class='". $sRegLineClassWA ."' style='width:15%;border:1px solid black;'");

        if ($bShowIO == true)
            HtmlMakeInputField("SelIndianOcean", $sType, $sRegLineClassIO, "Indian Ocean", true, "", "", $sJs, 1, "class='". $sRegLineClassIO ."' style='width:15%;border:1px solid black;'");

        HtmlLeerTd(4 - $nTabPlus, "width_70pr or");                 // Leere Tabs anhaengen
        HtmlTrClose();                                              // TR Schliessen


        if ($bShowDC == true)
        {
            HtmlTrOpen();                                           // TR Oeffnen
            $sWaText = 'Disclaimer: <br> The selection of private maritime security companies (PMSCs) on OCTOPUS follows a due diligence process by MRQ Octopus UG (trade name: "Marine Risk & Quality" or "MRQ"). In terms of PMSCs providing services in the Indian Ocean region, the relevant standard is ISO 28007.<br>In the West Africa region, an establised ISO standard does not exist as yet. MRQ selected PMSCs supporting OCTOPUS clients for the West Africa region have to comply fully with coastal states laws and regulations as being applicable upon concluding a transaction in OCTOPUS. However Marine Risk & Quality does not accept any liabilities for any act or omissions by any PMSC on OCTOPUS.<br> Neither does MRQ accept any liability for its vettings. This provision applies for all services on OCTOPUS and all regions of security support worldwide. <br> By continuing the user accepts these terms and conditions.'; //  ConvertCR2JsCR(ConvertCR2HtmlCR($sWaText))
            HtmlLeerTd(1, "or");                                    // Leere Tabs anhaengen
            HtmlMakeLabel(ConvertCR2JsCR($sWaText), "text_norm or", "", 4);         // Text anzeigen
            HtmlLeerTd(1, "or");                                    // Leere Tabs anhaengen
            HtmlTrClose();                                          // TR Schliessen
        }

        echo "</TABLE>\n";                                          // Tabelle schliessen
    }


//---
//- Buttons
//---
    echo "<TABLE style='width:100%;border:solid 0px;'>\n";          // Neue Tabelle
    HtmlTrOpen();                                                   // TR Oeffnen
    echo "<TD class='ohne_rahmen' width='60%' align='left'>\n";

    //printf("TmpShow=(%s), Back2Report=(%s), bBack=(%d), nList=(%d), sCoId=(%s)<br>\n", $_SESSION['TmpShow'], $aTmpArg['Back2Report'], $bBack, $nList, $sCoId);

    if ($_SESSION['TmpShow'] == 1)
        echo "<input type='button' value='Close' id='Close' name='Close' class='button' onclick=\"location.href='logout.php'\">\n";
    else
    {
        if ($aTmpArg['Back2Report'] == 1)
        {
            echo "<input type='button' value='Close' id='Back' name='Close' class='button' onclick=\"javascript:ContractClose('". $nMenuID ."', '". $nList ."', '9');\">\n";
        }
        elseif ($bBack == true)
        {
            if (($nList == TMP_CONTRACTS) &&
                ($sCoId != ""))
            {
                echo "<input type='button' value='Back' id='Back' name='Back' class='button' onclick=\"location.href='Contracts.php?B=". $nMenuID ."&li=". $nList ."&sm=". $aTmpArg['ReederId'] ."'\">\n";
            }
            else
            {
                if ($sRoleID == CLIENT_MRQ)
                {
                    $aUserData  = GetUserDetailsByUserId($_SESSION['UID']);             // Userdaten in Array ablegen
                    $_SESSION['compid'] = $aUserData[$nDefIdx]['fk_company'];
                }

                if ($aTmpArg['SCNo'] > 0)                           // Kommen aus Propose Liste Same Contract No
                    echo "<input type='button' value='Back' id='Back' name='Back' class='button' onclick=\"location.href='Contracts.php?B=". $nMenuID ."&li=". $nList ."&df=". $aTmpArg['df'] ."&dt=". $aTmpArg['dt'] ."&cf=". $aTmpArg['CancelFilter'] ."'\">\n";
                else                                                // Alles andere zurueck zum Menue
                {
                    if ($nList == NEW_VOYAGE)
                        echo "<input type='button' value='Back' id='Back' name='Back' class='button' onclick=\"javascript:ContractBack2Menu();\">\n";
                    else
                        echo "<input type='button' value='Back' id='Back' name='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
                }
            }
        }
        else
        {
            if ($aTmpArg['CancelFilter'] == 5)
            {
                echo "<input type='button' value='Close' id='Close' name='Close' class='button' onclick=\"javascript:ContractClose('". $nMenuID ."', '". $nList ."', '". $aTmpArg['CancelFilter'] ."');\">\n";
            }
            else
            {
                echo "<input type='button' value='Close' id='Close' name='Close' class='button' onclick=\"javascript:ContractClose('". $nMenuID ."', '". $nList ."', '". $aTmpArg['CancelFilter'] ."', '". $aTmpArg['DbOrder'] ."', '". $aTmpArg['SCNo'] ."', '". $aTmpArg['df'] ."', '". $aTmpArg['dt'] ."');\">\n";
            }
        }
    }

    //ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //ProtocN("Contracts: aTmpArg['WaIoRegion']", $aTmpArg['WaIoRegion'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if (($nList == NEW_VOYAGE) &&                                   // Nur bei New Transit
        ($aTmpArg['WaIoRegion'] == 0))                              // ohne Region
    {
        echo "</TD>\n";                                             // Tab
        HtmlTrClose();                                              //   schliessen
        return;                                                     // Direkt zurueck
    }


    if (($nList != NEW_VOYAGE) &&                                   // Ausser New
        ($nList != TMP_CONTRACTS))                                  // and TMP
    {
        if (($sRoleID == CLIENT_REEDER) ||                          // Ship Manager
            ($sRoleID == CLIENT_BROKER) ||                          // Broker
            ($sRoleID == CLIENT_PMSC) ||                            // PMSC
            ($sRoleID == CLIENT_MRQ))                               // MRQ
        {

// ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: aTmpArg['SCNo']", $aTmpArg['SCNo'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sMode", $sMode, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("Contracts: sCoId", $sCoId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Contract Propose List Uebersicht (Aufstellung Same Contracts)
//---
            if (($nList == PROPOSED_CONTRACTS) &&                   // Proposed Contracts
                ($aTmpArg['SCNo'] > 0) &&                           // Same Contracts gefuellt
                ($sMode == "") &&                                   // Kein Modus
                ($sCoId == "") &&                                   // Listenmodus (keine spezieller Contract)
                ($_SESSION['TmpShow'] == 0) &&                      // Kein Tmp Access
                ($aBerechtigung[$nBerID]['RW'] == 1))
            {
                //ProtocN("Contracts: Contract Propose List Uebersicht (Aufstellung Same Contracts)", "", false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//DebugArray($aTmpArg, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTmpArg", DEBUG_LOGFILE); // Debugausgabe des Arrays
                echo "<input type='button' value='Send general remark to all PMSCs'     id='sgr' name='sgr' class='button' onclick=\"javascript:SendGeneralRemark('". $nMenuID ."', '". $nList ."', '". $aTmpArg['SCNo'] ."');\">\n";
                echo "<input type='button' value='Withdraw whole transit'   id='wwt' name='wwt' class='button' onclick=\"javascript:ContractWithdrawnSCNo('". $nMenuID ."', '". $aTmpArg['SCNo'] ."', '". $nList ."', 'SO', '". $aTmpArg['Back2Report'] ."');\">\n";
                if ($sRoleID == CLIENT_MRQ)
                    echo "<input type='button' value='Print pricelist'      id='ppl' name='ppl' class='button' onclick=\"javascript:PrintPriceList('". $nMenuID ."', '". $aTmpArg['SCNo'] ."', '". $nList ."', 'SO', '". $aTmpArg['Back2Report'] ."');\">\n";
            }

//          ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//          ProtocN("Contracts: sMode", $sMode, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//          ProtocN("Contracts: sCoId", $sCoId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if (((($nList == CONTRACTED_VOYAGES) || ($nList == CONCLUDED_CONTRACTS)) &&
                (($sMode != "edit")) && ($sMode != "edit_concluded")) &&
                (($sCoId != "") && ($nList != NEW_VOYAGE)))
            {
                if ($aBerechtigung[$nBerID]['RW'] == 1)
                {
                    $nList = $aTmpArg['OldList'] > 0 ?  $aTmpArg['OldList'] : $nList;
                    echo "<input type='button' value='Edit' id='Edit' name='Edit' class='button' onclick=\"EditModus('". $nMenuID ."', '". $nList ."', '". $sCoId ."', '". $aTmpArg['Back2Report'] ."');\">\n";

                    if ((($sRoleID == CLIENT_REEDER) ||             // Nur Reeder
                        ($sRoleID == CLIENT_MRQ)) &&                //  und MRQ erhalten diesen Button
                        ($aTmpArg['WaIoRegion'] != WESTAFRICA))     //  wenn nicht Westafrica
                        echo "<input type='button' value='Change Guardcon' id='NewGuardconContact' name='NewGuardconContact' class='button' onclick=\"javascript:ChangeGuardconContact('". $nMenuID ."', '". GetShipManagerFromContractByContractId($aTmpArg['cDbId']) ."', '". GetGuardconAdrBox3IdByContractId($aTmpArg['cDbId']) ."', '". $aTmpArg['cDbId'] ."', '1');\">\n";
                }
            }
            elseif (((($nList == CONTRACTED_VOYAGES) || ($nList == CONCLUDED_CONTRACTS)) &&
                    (($sMode == "edit")) || ($sMode == "edit_concluded")) &&
                    (($sCoId != "") && ($nList != NEW_VOYAGE)))
            {
                if ($aBerechtigung[$nBerID]['RW'] == 1)
                {
                    $nList = $aTmpArg['OldList'] > 0 ?  $aTmpArg['OldList'] : $nList;
                    echo "<input type='button' value='Save / Send'  id='Save' name='Save' class='button' onclick=\"javascript:ContractSaveSend('". $nMenuID ."', '". $nList ."');\">\n";
                    echo "<input type='button' value='Cancel'       id='Cancel' name='Cancel' class='button' onclick=\"javascript:CancelEdit('". $nMenuID ."', '". $nList ."', '". $aTmpArg['Back2Report'] ."');\">\n";
                }
            }
        }

        if ((($nList == CONTRACTED_VOYAGES) ||
            ($nList == CONCLUDED_CONTRACTS) ||
            ($nList == COMPLETED_CONTRACTS)) &&
            (($sMode != "edit") && ($sMode != "edit_concluded")) &&
            ($sCoId != ""))
            echo "<input type='button' value='Print' id='Print' name='Print' class='button' onclick=\"PrintContract('". $nMenuID ."', '". $nList ."', '". $sCoId ."', '". $aTmpArg['cDbId'] ."');\">\n";
    }
    else
    {
        if ($aBerechtigung[$nBerID]['RW'] == 1)
        {
            if (($nList == NEW_VOYAGE) ||
                (($nList == TMP_CONTRACTS) && ($sCoId != "")))
            {
                if (($sRoleID == CLIENT_REEDER) ||
                    ($sRoleID == CLIENT_BROKER))
                {
                    //ProtocN("LIB: aTmpArg['CtrWithoutPmsc']", $aTmpArg['CtrWithoutPmsc'], true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $sButtonValue = $aTmpArg['CtrWithoutPmsc'] == 0 ? "Propose" : "Save";
                    echo "<input type='button' value='". $sButtonValue ."'   class='button' onclick=\"javascript:ProposeContract('". $nMenuID ."', '". $nList ."', '". $sCoId ."');\">\n";
                }

                echo "<input type='button' value='Temp Save' class='button' onclick=\"javascript:TempSaveContract('". $nMenuID ."', '10', '". $sCoId ."', '". $aTmpArg['ReederId'] ."');\">\n";
            }

            if (($sRoleID == CLIENT_REEDER) ||                      // Ship Manager
                ($sRoleID == CLIENT_BROKER))                        // Broker
            {
                //echo "<input type='button' value='Create Frame Contract' class='button' onclick=\"javascript:OpenFrameContract('". $nMenuID ."', '". $nList ."');\">\n";
            }
        }
    }

    if (($_SESSION['TmpShow'] == 0) &&
        ($aBerechtigung[$nBerID]['RW'] == 1) &&
        (($sCoId != "") &&
        ($nList != TMP_CONTRACTS)) &&
        (($sRoleID == CLIENT_REEDER) ||                             // Ship Manager
         ($sRoleID == CLIENT_BROKER)))                              // Broker
    {
        if (ExistTempAccess($aTmpArg['cDbId']) > 0)
            $sTmpAccessButtonColor = "background-color:#FFFF00;";
        else
            $sTmpAccessButtonColor = "";

        echo "<input type='button' value='Create temporary access' class='button' style='". $sTmpAccessButtonColor ."' onclick=\"javascript:CreateTmpShowAccess('". $nMenuID ."', '". $sCoId ."', '". $aTmpArg['cDbId'] ."', '". $aTmpArg['CompanyID'] ."');\">\n";
    }


    if ((($nList == CONCLUDED_CONTRACTS) ||
        ($nList == COMPLETED_CONTRACTS)) &&
        ($sCoId != ""))
    {
        if ($aTmpArg['CtrWithoutPmsc'] == 0)                        // Mit PMSC + Abrechnung
        {
            if (ExistMissionFolder($aTmpArg['cDbId']) > 0)
                $sTmpMfButtonColor = "background-color:#00FF00;";
            else
                $sTmpMfButtonColor = "";

            echo "<input type='button' value='Transit Folder' id='BuMissionFolder' name='BuMissionFolder' class='button' style='". $sTmpMfButtonColor ."' onclick=\"javascript:OpenMissionFolder('". $nMenuID ."', '". $aTmpArg['cDbId'] ."', '". $nList ."');\">\n";

            if (ExistPostReports($aTmpArg['cDbId']) > 0)
                $sTmpPrButtonColor = "background-color:#00FF00;";
            else
                $sTmpPrButtonColor = "";

            echo "<input type='button' value='Post Reports' id='BuPostReports' name='BuPostReports' class='button' style='". $sTmpPrButtonColor ."' onclick=\"javascript:OpenPostReports('". $nMenuID ."', '". $aTmpArg['cDbId'] ."', '". $nList ."');\">\n";
        }
    }


//---
//- Helpfile
//---
    if ($sHelpFile != "")
    {
        $sHelpFileName = match ($sRoleID) {
            CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
            CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
            default => $bMrqHelp == true ? "M_".$sHelpFile : "",
        }; // switch

        if ($sHelpFileName != "")
            echo "&nbsp;<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
    }

    if ($sRoleID != CLIENT_MRQ)
    {
        $aPersContact = GetPersonalContact($sRoleID);
        //DebugArray($aPersContact);
        echo "<script type='text/javascript'> var aPersContact = ". json_encode($aPersContact, JSON_THROW_ON_ERROR) ."; </script>";
        echo "<input type='button' value='Your personal contact' class='button' onclick=\"PersonalContact(aPersContact, '". (is_countable($aPersContact) ? count($aPersContact) : 0) ."', '". $sName ."', '". $sTitle ."', '". $_SESSION['myid'] ."', '". $_SESSION['whoiswho'] ."', '". $_SERVER['HTTP_HOST'] ."', '". $_SERVER['REQUEST_URI'] ."', '". $nMenuID ."', '". $sRoleID ."');\">\n";
    }

    if (($sRoleID == CLIENT_MRQ) &&
        (IsAdmHelpButtonEntitled($_SESSION['UID']) == true))
    {
        echo "<input type='button' value='Admin Set Help' class='button' onclick=\"SetAdmHelp('". $sName ."', '". $nMenuID ."', '". $sOriginalFile ."', '". $sHelpFile ."');\">\n";
    }

    echo "</TD>\n";


//---
//- Blaettern
//---
    echo "<TD class='ohne_rahmen' width='40%' align='right'>&nbsp;</TD>\n";

    HtmlTrClose();
    echo "</TABLE>\n";


//---
//- Titel
//---
    echo "<TABLE style='width:100%;border:solid 0px;'>\n";
    HtmlTrOpen();
    echo "<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
    echo "<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ." </span> <span class='title' id='TitleAdd'> </span>";
    echo "</TD>\n";
    HtmlTrClose();


//---
//- Message
//---
    if ($sMsg != "")
    {
        HtmlTrOpen();
        echo "<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
        echo "<span class='error' id='error'> ". $sMsg ." </span>\n";
        echo "</TD>\n";
        HtmlTrClose();
    }
    echo "</TABLE>\n";
    echo "<TABLE style='width:100%;border:solid 0px;table-layout:fixed;'>\n";
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name        :   OwnHtmlHeader                                           -
//-                                                                         -
//-             ACHTUNG. Aufgrund der vielen speziellen Besonderheiten      -
//-                         kann nicht auf die LIB Funktion zurueck-        -
//-                         gegriffen werden, sondern gibt es hier die      -
//-                         eigene Version                                  -
//-                                                                         -
//- Descript    :   HTML Header erzeugen                                    -
//- Args        :   (string) $sName         - Name der HTML Page/Funktion.. -
//-                 (string) $sOriginalFile - Base Filename                 -
//-                 (string) $sTitle        - HTML Seitentitel              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sFunction     - JavaScriptFunktion            -
//-                 (string) $sJSFile       - Java Script File              -
//-                 (string) $sJSFile2      - Java Script File 2            -
//- Ret-Values  :   keine (void)                                            -
//- created     :    9.01.2013 - B. Fischer                                 -
//- change      :   12.01.2015 - B. Fischer                                 -
//-                     - IE Quirks Mode -> IE8                             -
//---------------------------------------------------------------------------

function OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sFunction = "", $sJSFile = "", $sJSFile2 = "", $sJSFile3 = "")
{
    echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
//  echo "<!DOCTYPE html>\n";
    echo "\n<HTML>\n";
    echo "  <HEAD>\n";
    echo "  <TITLE> ". $sTitle ."</title>\n";
    echo "  <META http-equiv='X-UA-Compatible' content='IE=8' />\n";
    echo "  <META name='author' content='C@mper' />\n";
    echo "  <META name='robots' content='noindex' />\n";
    echo "  <META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";
    echo "  <link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";

    echo "  <script type=text/javascript src=jscript/jstools.js></script>\n";
    echo "  <script type=text/javascript src=jscript/ajax.js></script>\n";

    if ($sJSFile != "")
        echo "  <script type=text/javascript src=jscript/". $sJSFile .".js></script>\n";

    if ($sJSFile2 != "")
        echo "  <script type=text/javascript src=jscript/". $sJSFile2 .".js></script>\n";

    if ($sJSFile3 != "")
        echo "  <script type=text/javascript src=jscript/". $sJSFile3 .".js></script>\n";

    echo "  <script type=text/javascript>\n";
    echo "  <!--\n";
    echo "


            ". $sFunction ."


        ";

    echo "  -->\n";
    echo "  </script>\n";
    if (defined('AUTOSUGGEST') && AUTOSUGGEST)
    {
        echo "<style type='text/css'> @IMPORT 'autosuggest/autosuggest.css';</style>\n";
        echo "<script type='text/javascript' src='autosuggest/ajax-dynamic-list.js'></script>\n";
    }
    // XBT - Cross-Browser Tooltip
    if (defined('XBTOOLTIP') && XBTOOLTIP)
    {
        echo "<script type='text/javascript' src='jscript/xbtooltip.js'></script>\n";
    }
    echo "  </HEAD>\n";
} // OwnHtmlHeader()


//---------------------------------------------------------------------------
//- Name        :   OwnHtmlTabHeader                                        -
//-                                                                         -
//-             ACHTUNG. Aufgrund der vielen speziellen Besonderheiten      -
//-                         kann nicht auf die LIB Funktion zurueck-        -
//-                         gegriffen werden, sondern gibt es hier die      -
//-                         eigene Version                                  -
//-                                                                         -
//- Descript    :   Tabellen Header fuer HTML Page erzeugen                 -
//-                     bzw. Spaltenueberschriften erzeugen.                -
//- Args        :   (string) $sName         - Name der HTML Page/Funktion...-
//-                 (array)  $aColumnheader - Spaltenueberschriften         -
//-                 (array)  $aDbFields     - Datenbank Felder              -
//-                 (int)    $nFilter       - Filter                        -
//-                 (string) $sWrap         - Wrappen der Ueberschriftsspalt-
//-                 (int)    $nAnzLeer      - Anzahl Leerfelder am Ende     -
//-                 (string) $sShow         - Feld anzeigen                 -
//-                 (string) $sAddStr       - String wird angefuegt         -
//-                 (bool)   $bSort         - true Sortierung  zulassen     -
//-                 (bool)   $bReadOnly     - Nur Anzeige                   -
//-                 (bool)   $bExport       - Export Version                -
//-                 (array)  $aColumsize    - Spaltenbreite                 -
//-                 (int)    $nTableWidth   - Tabellenbreite                -
//-                 (int)    $nColspan      - Tab Spalten                   -
//- Ret-Values  :   keine (void)                                            -
//- created     :   10.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $nFilter = 0, $sWrap = "nowrap", $nAnzLeer = 0, $sShow = "", $sAddStr = "", $bSort = false, $bReadOnly = false, $bExport = false, $aColumsize = [], $nTableWidth = 100, $nColspan = 1)
{
    $bExport == true ? $nBorder = 1  : $nBorder = 0;
    $bExport == true ? $nAnzLeer = 0 : "";

    echo "  <TR><TD class='ohne_rahmen' colspan='". $nColspan ."'>\n";

    $sTableWidthAdd = "";
    $sTableWidthAdd = $nTableWidth > 0 ? " width:". $nTableWidth ."%;" : "";
    echo "<TABLE class='table' style='margin-top:10px; border:solid 1px;". $sTableWidthAdd ."'>\n";
    echo "  <thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
    foreach ($aColumnheader AS $nKey => $sHeader)
    {
        $aDbFields[$nKey] != "" ? $sFn = $aDbFields[$nKey] : "";

        !empty($aColumsize) ? $sWidth = "width:".$aColumsize[$nKey].";" : $sWidth = "";
        echo "  <th class='tabheader' style='". $sWidth ." vertical-align:top;' ". $sWrap .">". $sHeader ."";

        if ($bSort == true)
        {
            switch ($aDbFields[$nKey])                              // DB Feld auswerten
            {
                case "Do":                                          // Spalte ohne Sort
                case "GrantedAccess":                               // Spalte ohne Sort
                case "LastAction":                                  // Spalte ohne Sort
                case "Status":                                      // Spalte ohne Sort
                case "Price":
                case "Proposals":
                    break;

                default:                                            // Sort Buttons anzeigen
                    echo "<span style='white-space:pre;'>";
                    echo "&nbsp;&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_oben_b.gif' border=0></a>".
                         "&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."%20DESC\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_unten_b.gif' border=0></a>";
                    echo "</span>";
                    break;
            } // switch
        }
        echo "</TH>\n";
    } // foreach

    if ($nAnzLeer > 0)                                              // Anzahl Leerfelder fuellen
        echo "  <th class='tabheader' colspan=". $nAnzLeer ." style='width:1%' style='vertical-align: top;'>&nbsp;</th>\n";

    echo "  </TR></thead>\n";
} // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name        :   RemoveTempContract                                      -
//- Descript    :   Temp Contract incl. PMSC + ViaPorts aus DB loeschen     -
//- Args        :   (int)    $nRemoveTmpCtrId   - Contract DB ID            -
//- Ret-Values  :   (string) $sMsg      - Message bei Fehler                -
//- created     :   17.01.2013 - B. Fischer                                 -
//- change      :   16.07.2013 - B. Fischer                                 -
//-                     - Last Action Message fuer Reopen eingebunden       -
//-                 21.10.2013 - B. Fischer                                 -
//-                     - Bei reopen Concluded Contracts, alle beteiligten  -
//-                         Contracte wieder freigeben (auch withdrawn)     -
//---------------------------------------------------------------------------

function RemoveTempContract($nRemoveTmpCtrId)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $sMsg = "";
    $db   = new db();                                               // Neues Datenbank Object

    $sSqlDelTmpPmsc = "UPDATE TmpContractPmsc SET Aktiv = 0 WHERE TmpContractID = ". $nRemoveTmpCtrId .";";

    if ($bSqlExecAUS == false)
        $aDbResult  = $db->execute($sSqlDelTmpPmsc);
    else
        ProtocN("Contracts: sSqlDelTmpPmsc", $sSqlDelTmpPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $sSqlDelTmpVia = "UPDATE TmpContractVia SET Aktiv = 0 WHERE TmpContractID = ". $nRemoveTmpCtrId .";";

    if ($bSqlExecAUS == false)
        $aDbResult  = $db->execute($sSqlDelTmpVia);
    else
        ProtocN("Contracts: sSqlDelTmpVia", $sSqlDelTmpVia, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $sSqlDelTmpContract = "UPDATE TmpContracts SET Aktiv = 0 WHERE ID = ". $nRemoveTmpCtrId .";";

    if ($bSqlExecAUS == false)
        $aDbResult  = $db->execute($sSqlDelTmpContract);
    else
        ProtocN("Contracts: sSqlDelTmpContract", $sSqlDelTmpContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    unset($db);                                                     // Datenbank Objekt loeschen

    return $sMsg;
} // RemoveTempContract()


//---------------------------------------------------------------------------
//- Name        :   ReopenWithdrawnContract                                 -
//- Descript    :   Wieder Oeffen eines zurueckgezogenen Contracts          -
//- Args        :   (int)    $nReOpenId - Contract DB ID                    -
//-                 (string) $sMode     - Modus                             -
//- Ret-Values  :   (string) $sMsg      - Message bei Fehler                -
//- created     :   17.01.2013 - B. Fischer                                 -
//- change      :   16.07.2013 - B. Fischer                                 -
//-                     - Last Action Message fuer Reopen eingebunden       -
//-                 21.10.2013 - B. Fischer                                 -
//-                     - Bei reopen Concluded Contracts, alle beteiligten  -
//-                         Contracte wieder freigeben (auch withdrawn)     -
//---------------------------------------------------------------------------

function ReopenContract($nReOpenId, $sMode)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $nDeb           = false;                                        // Debug
    $sMsg           = "";                                           // Messagestring
    $sStateText1    = "";
    $sStateText2    = "";
    $sStateText2    = "";
    $sByText1       = "";
    $sByText2       = "";
    $sProposalText  = "";

    $aSameContr = GetSameContractIDs($nReOpenId);
    //protoc("aSameContr", print_r($aSameContr, true), DEBUG_LOGFILE);

    switch ($sMode)
    {
        case "rewdr":                                               // Reopen Withdrawn
            $sStateText1    = "Withdrawn = NULL";
            $sByText1       = ", BySo = NULL ";
            break;

        case "redec":                                               // Reopen Declined
            $sStateText1    = "DeclinedBySo = NULL";
            $sByText1       = ", BySo = NULL";
            $sStateText2    = ", DeclinedByPmsc = NULL";
            $sByText2       = ", ByPmsc = NULL";
            break;

        case "recon":                                               // Reopen Concluded
            $sStateText1    = "ConcludedBySo = NULL";
            $sByText1       = ", BySo = NULL";
            $sStateText2    = ", ConcludedByPmsc = NULL";
            $sByText2       = ", ByPmsc = NULL";
            $sStateText3    = ", Withdrawn = NULL";
            $sProposalText  = ", ConcludeWithPricingID = NULL";
            break;
    } // switch

    foreach ($aSameContr AS $aSameContrEntry)
    {
        $sSqlContract = "   UPDATE  Contracts
                            SET     ". $sStateText1 ."
                                    ". $sByText1 ."
                                    ". $sStateText2 ."
                                    ". $sByText2 ."
                                    ". $sStateText3 ."
                                    ". $sProposalText ."
                            WHERE   ID = ". $aSameContrEntry['ID'] ."
                        ;";

        if ($nDeb == true)
            ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSqlContract);
            unset($db);

            if ($aDbResult == false)
            {
                ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "Contracts: Problems occurred when saving <br>";
            }
        }
        else
            ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, "test.log");

        if ($sMsg == "")
            SecureInput($_POST['ReOpenChange'] == "1")  ? InsertContractLastAction($aSameContrEntry['ID'], "Contract ReOpen")    : "";
    } // foreach

    return $sMsg;
} // ReopenContract()


//---------------------------------------------------------------------------
//- Name        :   SelectCharterer                                         -
//- Descript    :   HTML Selectionsbox (DropDown) Charterer                 -
//- Args        :   (int)   $nReederID          - Reeder ID                 -
//-                 (int)   $nChartererID       - Charterer ID              -
//-                 (int)   $nGuardconBox3Typ   - Box Typ (Charterer/Client -
//- Ret-Values  :   keine (void)                                            -
//- created     :   12.11.2015 - B. Fischer                                 -
//- changes     :   23.11.2017 - B. Fischer                                 -
//-                     - GetGuardconAdrBox3() eingebunden                  -
//-                  4.05.2018 - B. Fischer                                 -
//-                     - Button ID NewGuardconContact ausgeblendet         -
//---------------------------------------------------------------------------

function SelectCharterer($nMenuID, $nReederID, $nChartererID, $nGuardconBox3ID, &$nGuardconBox3Typ)
{
    $aCharterer = GetGuardconAdrBox3($nReederID, $nGuardconBox3Typ, 1, $nGuardconBox3ID);   // Charterer Daten einlesen
    //DebugArray($aCharterer, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aCharterer", DEBUG_LOGFILE);   // Debugausgabe des Arrays
    //ProtocN("Contracts: nGuardconBox3Typ", $nGuardconBox3Typ, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($nGuardconBox3Typ == 2)                                     // Daten aus ContractAltGuardconB3
        $nChartererID = $nGuardconBox3ID;

    echo "<TD colspan='3' class='ohne_rahmen width_200px'>\n";
    echo "<SELECT name='ChartererID' id='ChartererID'>\n";
    echo "<OPTION value=0> </OPTION>\n";

    foreach ($aCharterer AS $nChartererKey => $aChartererValue)
    {
        $aChartererValue['ID'] == $nChartererID ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $aChartererValue['ID'] ."' ". $sSelect ."> ". $aChartererValue['ChartererName'] ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
//  echo "&nbsp;<INPUT class='button_border name='NewGuardconContact' id='NewGuardconContact' type='button' value='Add new Address' onclick=\"javascript:ChangeGuardconContact('". $nMenuID ."', '". $nReederID ."', '". $nChartererID ."', '0', '0');\">\n";
    echo "</TD>\n";
} // SelectCharterer()


//---------------------------------------------------------------------------
//- Name        :   SelectReeder                                            -
//- Descript    :   HTML Selectionsbox (DropDown) Reeder                    -
//-                     Es werden nur Reeder ausgewaehlt, die in den        -
//-                     Contracten oder Draft Contracten enthalten sind     -
//-                     oder ALL, wenn Flag gesetzt                         -
//- Args        :   (int)   $nMenuID            - Menue ID                  -
//-                 (int)   $nReederID          - Reeder ID                 -
//-                 (int)   $nList              - Listenart                 -
//-                 (int)   $nCancelFilter      - Cancel Filter             -
//-                 (int)   $nCtrWithoutPmsc    - Ohne Pmsc + Abrechnung    -
//-                 (int)   $nRegFilterId       - Region Filter ID          -
//-                 (int)   $nAll               - Alle Reeder auflisten     -
//- Ret-Values  :   keine (void)                                            -
//- created     :    7.03.2013 - B. Fischer                                 -
//- changes     :   26.03.2015 - B. Fischer                                 -
//-                     - Reeder nur aus TmpContracts auslesen zugefuegt    -
//-                 24.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc zugefuegt                        -
//-                  4.07.2019 - B. Fischer                                 -
//-                     - $nRegFilterId zugefuegt                           -
//-                 28.08.2019 - B. Fischer                                 -
//-                     - Selektion der Region eingebunden                  -
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $nReederID, $nList, $nCancelFilter, $nCtrWithoutPmsc, $nRegFilterId, $nAll = false)
{
    //ProtocN("Contracts: nRegFilterId", $nRegFilterId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $sAddWhere  = "";
    $sTable     = $nList == TMP_CONTRACTS ? "TmpContracts" : "Contracts";

    if ($nAll == true)
    {
        switch ($nRegFilterId)
        {
            case WESTAFRICA:
                $sAddWhere = " AND lc.Westafrica = 1 ";
                break;

            case INDIANOCEAN:
                $sAddWhere = " AND lc.IndianOcean = 1 ";
                break;
        } // switch

        $sSql   =   "   SELECT      DISTINCT
                                    lc.ID               AS  ID,
                                    lc.Name             AS  ShipManagerName
                        FROM        lov_clients         AS  lc
                        WHERE       lc.deleted IS NULL
                                    AND lc.activated IS NOT NULL
                                    AND lc.role = '" . CLIENT_REEDER . "'
                                    ". $sAddWhere ."
                ;";
    }
    else
    {
        $sSql   =   "   SELECT      DISTINCT
                                    c.CompanyID         AS  ID,
                                    lc.Name             AS  ShipManagerName
                        FROM        ". $sTable ."       AS  c
                        LEFT JOIN   lov_clients         AS  lc  ON  lc.ID = c.CompanyID
                        WHERE       lc.deleted IS NULL
                                    AND lc.activated IS NOT NULL
                                    AND lc.role = '" . CLIENT_REEDER . "'
                                    ". $sAddWhere ."
                    ;";
    }
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aReeder    = $db->GetDBAssoc($sSql);
    unset($db);

    echo "<TD class='norm_text ohne_rahmen' colspan='3'> Select ship manager:\n";

    if (($nList == NEW_VOYAGE) && ($nReederID == ""))
    {
        echo "<SELECT class='width_250px' name='reeder' id='reeder' onchange=\"SelReeder(this, '". $nMenuID ."', '". $nList ."', '". $nCancelFilter ."', '". $nCtrWithoutPmsc ."', '". $nRegFilterId ."');\">\n";
        echo "<OPTION value='0'> </OPTION>\n";
    }
    else
        echo "<SELECT class='width_250px' name='reeder' id='reeder' >\n";

    if (($nList != TMP_CONTRACTS) &&
        ($nList != NEW_VOYAGE))
        echo "<OPTION value='0'>all</OPTION>\n";

    foreach ($aReeder AS $aReederEntry)
    {
        $sSelected = $nReederID == $aReederEntry['ID'] ? " selected" : "";
        echo "<OPTION value='". $aReederEntry['ID'] ."' ". $sSelected ."> ". htmlentities((string) $aReederEntry['ShipManagerName']) ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
    echo "</TD>\n";
} // SelectReeder()


//---------------------------------------------------------------------------
//- Name        :   SelectRegion                                            -
//- Descript    :   Selectionsbox fuer Region                               -
//- Args        :   (int)  $nMenuId     - Menu ID                           -
//-                 (int)  $nRegionId   - Region ID                         -
//-                 (int)  $nTabIndex   - Tab Index                         -
//- Ret-Values  :   keine (void)                                            -
//- created     :   10.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectRegion($nMenuId, $nRegionId, $nTabIndex = 0)
{
    $sTabindex = null;
    $sSelect = "";

    $sSql = "SELECT ID, Name FROM lov_areas WHERE deleted IS NULL ORDER BY sort, name;";
    //ProtocN("Conracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aRegions   = $db->GetDBAssoc($sSql);
    unset($db);

    if ($nTabIndex > 0)
        $sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

    echo "<TD colspan='2' class='ohne_rahmen width_200px'>\n";
    echo "<SELECT name='Region' id='Region' ". $sTabindex ." onchange=\"javascript:ShowPmsc('". $nMenuId ."', this.options[this.selectedIndex].value); return true;\">\n";
    echo "<OPTION value=0> </OPTION>\n";

    foreach ($aRegions AS $nRegionKey => $aRegionValue)
    {
        $aRegionValue['ID'] == $nRegionId ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $aRegionValue['ID'] ."' ". $sSelect ."> ". $aRegionValue['Name'] ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectRegion()


//---------------------------------------------------------------------------
//- Name        :   SelectUseCondition                                      -
//- Descript    :   Use Condition selektieren (dropdown)                    -
//- Args        :   (array)  $aUseContract  - Contract Owner Array          -
//-                 (int)    $nCondition    - Selektierter Owner            -
//-                 (int)    $nMyId         - Index                         -
//-                 (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nPmscId       - PMSC ID                       -
//- Ret-Values  :   keine (void)                                            -
//- created     :   26.11.2013 - B. Fischer                                 -
//- change      :   27.11.2013 - B. Fischer                                 -
//-                     - $nReederID + nPmscId zugefuegt                    -
//-                     - GetTermsByCompanyId() eingebunden                 -
//-                     - Array entsprechend vorhandenen Terms erzeugen     -
//---------------------------------------------------------------------------

function SelectUseCondition($aUseContract, $nCondition, $nMyId, $nReederID, $nPmscId)
{
//printf("nCondition=(%s), nMyId=(%s), nReederID=(%s), nPmscId=(%s)<br>\n", $nCondition, $nMyId, $nReederID, $nPmscId);
//DebugArray($aUseContract, "aUseContract");

    $aTermsSo   = GetTermsByCompanyId($nReederID, 0);               // SO Terms aus DB lesen
    //DebugArray($aTermsSo, "aTermsSo");                            // Debug Anzeige
    $aTermsPmsc = GetTermsByCompanyId($nPmscId, 0);                 // PMSC Terms aus DB lesen
    //DebugArray($aTermsPmsc, "aTermsPmsc");                        // Debug Anzeige
    $aTermMrq   = GetTermsByCompanyId(0, 0);                        // MRQ Terms aus DB lesen
    //DebugArray($aTermMrq, "aTermMrq");                            // Debug Anzeige

// Alle Terms
    if (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&                                   // SO Terms vorhanden
        ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&                                 // UND PMSC Terms vorhanden
        ((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))                                     // UND MRQ Terms vorhanden
    {
        $aUseContr = $aUseContract;                                 // Array komplett uebernehem
    }
    elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&                               // SO Terms vorhanden
            ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&                            // ABER keine PMSC Terms vorhanden
            ((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))                                // UND keine MRQ Terms vorhanden
    {
        $aUseContr = ['', 'X', 'Ship Manager', 'X'];           // Nur SO Terms
    }
    elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&                              // Keine SO Terms vorhanden
            ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&                             // ABER PMSC Terms vorhanden
            ((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))                                // UND keine MRQ Terms vorhanden
    {
        $aUseContr = ['', 'X', 'X', 'PMSC'];                   // Nur PMSC Terms
    }
    elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&                              // Keine SO Terms vorhanden
            ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&                            // UND keine PMSC Terms vorhanden
            ((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))                                 // ABER MRQ Terms vorhanden
    {
        $aUseContr = ['', 'MRQ', 'X', 'X'];                    // Nur MRQ Terms
    }
    elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&                               // SO Terms vorhanden
            ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&                             // UND PMSC Terms vorhanden
            ((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))                                // ABER keine MRQ Terms vorhanden
    {
        $aUseContr = ['', 'X', 'Ship Manager', 'PMSC'];        // Nur SO + PMSC Terms
    }
    elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&                               // SO Terms vorhanden
            ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&                            // ABER keine PMSC Terms vorhanden
            ((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))                                 // ABER MRQ Terms vorhanden
    {
        $aUseContr = ['', 'MRQ', 'Ship Manager', 'X'];         // Nur SO + MRQ Terms
    }
    elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&                              // Keine SO Terms vorhanden
            ((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&                             // ABER kPMSC Terms vorhanden
            ((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))                                 // UND MRQ Terms vorhanden
    {
        $aUseContr = ['', 'MRQ', 'X', 'PMSC'];                 // Nur PMSC + MRQ Terms
    }

    echo "<TD class='ohne_rahmen contract_info_bg'>\n";
    echo "<SELECT name='UseCondition[". $nMyId ."]' id='UseCondition[". $nMyId ."]'>\n";

    foreach ($aUseContr AS $nContrKey => $aUseContrEntry)
    {
        if (($nContrKey == 0) || ($aUseContrEntry == 'X'))          // Erstes + leeres Element uebergehen
            continue;

        $nContrKey == $nCondition ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $nContrKey ."' ". $sSelect ."> ". $aUseContrEntry ." </OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectUseCondition()


//---------------------------------------------------------------------------
//- Name        :   SelectWaIo                                              -
//- Descript    :   Selektion West Afrika / Indian Ocean                    -
//- Args        :   (int)    $nRegFilterId  - Region Filter ID              -
//- Ret-Values  :   keine (void))                                           -
//- created     :   26.06.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectWaIo($nRegFilterId)
{
//---
//- Westafrika / Indian Ocean Filter
//---
    $aReg = ['all', 'Westafrica', 'India Ocean'];
    echo "<TD colspan='2' class='norm_text ohne_rahmen'> Select region:\n";
    echo "<SELECT class='width_110px' name='RegFilter' id='RegFilter'>\n";

    foreach ($aReg AS $nRegKey => $sRegText)
    {
        $sSelect = $nRegFilterId == $nRegKey ? 'selected' : '';
        echo "<OPTION value='". $nRegKey ."' ". $sSelect .">$sRegText</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
    echo "</TD>\n";
} // SelectWaIo()


//---------------------------------------------------------------------------
//- Name        :   ShowListSameContractNoList                              -
//- Descript    :   Auflisten der Contracte mit Same Contract No (gruppiert)-
//- Args        :   (int)    $nMenuID           - Menue ID                  -
//-                 (int)    $nList             - Listenart                 -
//-                 (string) $sRoleID           - Role ID                   -
//-                 (int)    $nCompanyID        - Company ID                -
//-                 (array)  $aAccess4          - Access for                -
//-                 (int)    $nReederID         - Reeder ID                 -
//-                 (int)    $nCancelFilter     - Cancelfilter              -
//-                 (string) $sDateFrom         - Datum von                 -
//-                 (string) $sDateTo           - Datum bis                 -
//-                 (bool)   $bStart            - Startaufruf               -
//-                 (string) $sDbOrder          - Sortierfolge              -
//-                 (int)    $nBack2Report      - Back to Report            -
//-                 (int)    $nCtrWithoutPmsc   - Contr ohne PMSC           -
//-                 (int)    $nRegFilterId      - Regionen Filter           -
//- Ret-Values  :   keine (void)                                            -
//- created     :   19.06.2015 - B. Fischer                                 -
//- changes     :   25.06.2015 - B. Fischer                                 -
//-                     - $nBack2Report zugefuegt                           -
//-                 12.07.2017 - B. Fischer                                 -
//-                     - $aAccess4 zugefuegt                               -
//-                 29.01.2018 - B. Fischer                                 -
//-                     - $nCtrWithoutPmsc zugefuegt                        -
//-                 26.06.2019 - B. Fischer                                 -
//-                     - $nRegFilterId zugefuegt                           -
//-                     - case "WestAfrika" + "IndianOcean" eingebunden     -
//---------------------------------------------------------------------------

function ShowListSameContractNoList($nMenuID, $nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder, $nBack2Report, $nCtrWithoutPmsc, $nRegFilterId)
{
    $sName = null;
    $nCols          = 12;
    $nZeile = 0;
    $aColumnheader  = ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "West africa", "Indian Ocean", "Entry Point", "Entry ETA", "Exit Point", "Exit ETA"];
    $aDbFields      = ["ContractID", "CompanyName", "VesselName", "IMO", "WestAfrica", "IndianOcean", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta"];

    $aSameContracts = GetListSameContractNo($nList, $sRoleID, $nCompanyID, $aAccess4, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $nCtrWithoutPmsc, $sDbOrder, $nRegFilterId);
    //DebugArray($aSameContracts, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aSameContracts", DEBUG_LOGFILE);   // Debugausgabe des Arrays
    //ProtocN("Contracts: count(aSameContracts)", count($aSameContracts), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    HtmlTrOpen();
    echo "<TD colspan='". $nCols ."'>\n";
    OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", "", false, false, false, [], 100, $nCols);


//---
//- Daten anzeigen
//---
    if ((is_countable($aSameContracts) ? count($aSameContracts) : 0) > 0)                                 // Contracte vorhanden?
    {
        foreach($aSameContracts AS $aDbEntry)                       // Contracte durchlaufen
        {
            HtmlTrOpen();                                           // TR oeffnen

            foreach ($aDbFields AS $sFn)
            {
                if ($aDbEntry['CtrWithoutPmsc'] == 1)               // Es werden hier keine Contracte ohne PMSC angezeigt
                    continue;                                       //  also... uebergehen

                $nId            = $aDbEntry['ContractID'];          // Contract ID
                $nSCNo          = $aDbEntry['SCNo'];                // Contract with Same Contract No
                $nContrRefId    = $aDbEntry['ID'];                  // Contract Ref ID
                $nTotal         = 0;
                $sStyle2        = "";
                $sCssClass      = "norm_text";                      // Default Class
                $sStatus        = GetContractStatus($nContrRefId);  // Contract Status ermitteln

                if ($nZeile % 2 == 0)
                    $sStyleFirst = "background-color:Gainsboro;";
                else
                    $sStyleFirst = "background-color: #FFFFFF; ";

                $sFn != "" ? $sText = $aDbEntry[$sFn] : "";

                switch ($sFn)                                       // Auswerten den Feldnamens
                {
                    case "ContractID":
                        $sButtonText = $aDbEntry['VesselName']. " ".$aDbEntry['BoardingEta'];
                        $sText = "<input type='button' value='". $sButtonText ."' class='button_small' style='width:200px' onclick=\"javascript:ListContractSCNo('". $nMenuID ."', '". $nSCNo ."', '". $nList ."', '". $nCancelFilter ."', '". $sDateFrom ."', '". $sDateTo ."', '". $sDbOrder ."', '". $nBack2Report ."');\">\n";
                        break;

                    case 'WestAfrica':
                        $sStyle2 = "text-align:center;";
                        $sText = $sText == 0 ? "<img src=\"images/nok.jpg\" border=0>" : "<img src=\"images/ok.jpg\" border=0>";
                        break;

                    case 'IndianOcean':
                        $sStyle2 = "text-align:center;";
                        $sText = $sText == 0 ? "<img src=\"images/nok.jpg\" border=0>" : "<img src=\"images/ok.jpg\" border=0>";
                        break;

                    default:                                        // Alles andere default
                        $sStyle2 = "";
                        break;
                } // switch

                $sStyle = $sStyleFirst . $sStyle2;
                HtmlMakeLabel($sText, $sCssClass, $sStyle);
            } // foreach

            HtmlTrClose();
            $nZeile++;                                              // Zeilenzaehler erhoehen
        } // foraech
    }
    HtmlTabHeaderFoot();                                            // Tabelle schliessen
} // ShowListSameContractNoList()


//---------------------------------------------------------------------------
//- Name        :   SetApprovedDeclinedByPmsc                               -
//- Descript    :   ApproveDeclineByPmsc Schalter in DB setzen              -
//- Args        :   (int)    $nContractRefId    -   Contract Ref ID         -
//- Ret-Values  :   keine (void)                                            -
//- created     :   16.01.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SetApprovedDeclinedByPmsc($nContractRefId)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern

    //ProtocN("Contracts: nApproveDeclineByPmsc", $nApproveDeclineByPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $sSql = "   UPDATE  Contracts
                SET     ApproveDeclineByPmsc = 1
                WHERE   ID = ". $nContractRefId ."
            ;";
    //ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSql);
        unset($db);
    }
} // SetApprovedDeclinedByPmsc()


//---------------------------------------------------------------------------
//- Name        :   SetzeContractsMitSameContrIdWithdrawn                   -
//- Descript    :   Contracte mit Same Contract ID zurueckziehen            -
//- Args        :   (int)    $nCwdId        - Contract DB ID                -
//-                 (string) $sWho          - SM oder PMSC                  -
//-                 (int)    $nAuchDiesen   - Auch diesen Contract melden   -
//-                 (int)    $nSCNo         - Same Contract No              -
//- Ret-Values  :   keine (void)                                            -
//- created     :   29.04.2013 - B. Fischer                                 -
//- change      :    7.09.2015 - B. Fischer                                 -
//-                     - SendEmailAlert() aus WithdrawnContracts()         -
//-                         hierher verlegt                                 -
//-                 24.09.2015 - B. Fischer                                 -
//-                     - $nAuchDiesen + $nEmailId zugefuegt                -
//-                 30.09.2015 - B. Fischer                                 -
//-                     - Role Parameter in SendEmailAlert mit info belegt  -
//-                  6.11.2015 - B. Fischer                                 -
//-                     - $nSCNo zugefuegt                                  -
//-                 20.03.2017 - B. Fischer                                 -
//-                     - Bugfix: nur einzelnen Contract withdrawn          -
//---------------------------------------------------------------------------

function SetzeContractsMitSameContrIdWithdrawn($nCwdId, $sWho = "", $nAuchDiesen = 0, $nSCNo = 0)
{
    $aSameContr = [];
    global $bEmailAUS;
    $nDefIdx = 1;                                                   // Default Index

//  ProtocN("Contracts: nCwdId", $nCwdId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: sWho", $sWho, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: nAuchDiesen", $nAuchDiesen, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("Contracts: nSCNo", $nSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if (($nSCNo == 0) &&                                            // keine SCNo vorhanden
        ($nCwdId > 0))                                              // Contract ID vorhanden
    {
        if ($nAuchDiesen == 2)
            $aSameContr[]['ID'] = $nCwdId;                          // Nur diesen withdrawn
        else
            $aSameContr = GetSameContractIDs($nCwdId);              // SCNo ermitteln

        //DebugArray($aSameContr,   "Contracts -1- ". __FUNCTION__ ." - ". __LINE__ ." - aSameContr", "test.log");  // Debugausgabe des Arrays
        ProtocN("Contracts -1- nAuchDiesen", $nAuchDiesen, false, __FUNCTION__, __LINE__, "test.log");
    }
    else
    {
        $aSameContr = GetContractIdsBySCNo($nSCNo);                 // Contract IDs der SCNo    Alle withdrawn
        //DebugArray($aSameContr,   "Contracts -2- ". __FUNCTION__ ." - ". __LINE__ ." - aSameContr", "test.log");  // Debugausgabe des Arrays
        ProtocN("Contracts -2- nAuchDiesen", $nAuchDiesen, false, __FUNCTION__, __LINE__, "test.log");
        $nCwdId = $aSameContr[$nDefIdx]['ID'];                      // eine Contract ID merken
        //ProtocN("Contracts: Alle Contract withdrawn - nSCNo=(". $nSCNo ."), nCwdId", $nCwdId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }

    //DebugArray($aSameContr,   "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aSameContr", DEBUG_LOGFILE); // Debugausgabe des Arrays

    $nEmailId = 8;
    $sInfo    = "";

    foreach ($aSameContr AS $aSameContrEntry)
    {
        if ($nAuchDiesen == true)
        {
            WithdrawnContract($aSameContrEntry['ID'], $sWho);
            //ProtocN("Contracts: if - withdraw - aSameContrEntry['ID']", $aSameContrEntry['ID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            InsertContractLastAction($aSameContrEntry['ID'], "Contract Withdrawn");
            $nEmailId = 13;
        }
        else
        {
            if ($aSameContrEntry['ID'] != $nCwdId)
            {
                WithdrawnContract($aSameContrEntry['ID'], $sWho);
                //ProtocN("Contracts: else if - withdraw - aSameContrEntry['ID']", $aSameContrEntry['ID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                InsertContractLastAction($aSameContrEntry['ID'], "Contract Withdrawn");
                $nEmailId = 8;
                $sInfo = "all";
            }
        }
    } // foreach

    if ($bEmailAUS == false)                                        // email aktiviert ?
    {
        if ($sWho == "SO")                                          // Ship Manager ?
            $sMsg = SendEmailAlert($nEmailId, $nCwdId, "", $sInfo, __FUNCTION__, __LINE__); // Declined by SM alert
    }
} // SetzeContractsMitSameContrIdWithdrawn()


//---------------------------------------------------------------------------
//- Name        :   TmpContracts                                            -
//- Descript    :   Auflisten der Tmp Contracts                             -
//- Args        :   (array)  $aBerechtigung - Berechtigungsarray            -
//-                 (int)    $nBerID        - Berechtigungs ID              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sName         - Name der HTML Page/Funktion...-
//-                 (string) $sOriginalFile - Original Dateiname            -
//-                 (int)    $nList         - Listenart                     -
//-                 (int)    $nCompanyID    - Company ID                    -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nCancelFilter - Cancelfilter                  -
//-                 (string) $sDateFrom     - Datum von                     -
//-                 (string) $sDateTo)      - Datum bis                     -
//- Ret-Values  :   keine (void)                                            -
//- created     :    9.02.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

    function TmpContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nCompanyID, $sRoleID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder)
    {
        $nCols = 10;
        $nZeile = 0;

        //protoc("nReederID", $nReederID);

        $aColumnheader  = array("Temp Name",    "Ship Manager / Broker",    "Vessel",       "IMO",  "Entry Point",      "Entry ETA",    "Exit Point",   "Exit ETA", "");
        $aDbFields      = array("CtName",       "CompanyName",              "VesselName",   "IMO",  "BoardingPoint",    "BoardingEta",  "DropOffPoint", "DropOffEta",   "Do");

        $aTmpContracts = GetTmpContracts($sRoleID, $nCompanyID, $nReederID, $nCancelFilter, "", "", $bStart, $sDbOrder);
        //DebugArray($aTmpContracts, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aTmpContracts");


        HtmlTrOpen();
        echo "<TD colspan='". $nCols ."'>\n";
        OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", "", true, false, false, array(), 100, $nCols);

//---
//- Daten anzeigen
//---
    if ((is_countable($aTmpContracts) ? count($aTmpContracts) : 0) > 0)
    {
        foreach($aTmpContracts AS $aDbEntry)
        {
            HtmlTrOpen();

                foreach ($aDbFields AS $sFn)
                {
                    $nTmpId         = $aDbEntry['ID'];                  // Tmp Contract ID
                    $nTmpName       = $aDbEntry['CtName'];              // Tmp Contract Name
                    $nTotal         = 0;
                    $sStyle2        = "";
                    $sCssClass      = "norm_text";                      // Default Class
                    $sStatus        = GetContractStatus($nTmpId);  // Contract Status ermitteln

                    if ($nZeile % 2 == 0)
                        $sStyleFirst = "background-color:Gainsboro;";
                    else
                        $sStyleFirst = "background-color: #FFFFFF; ";

                    $sFn != "" ? $sText = $aDbEntry[$sFn] : "";

                    switch ($sFn)                                       // Auswerten den Feldnamens
                    {
                        case "CtName":
                            $sText = "<input type='button' value='". $nTmpName ."' class='button_small' style='width:150px' onclick=\"javascript:OpenTmpContract('". $nMenuID ."', '". $nTmpId ."', '10', '". $nReederID ."', '". $sDbOrder ."');\">\n";
                            break;

                        case "Do":
                            $sText = "<input type='button' value='Delete' class='button_small' style='background-color:#DCDCDC;color:#000000;' onclick=\"javascript:DeleteTmpContract('". $nMenuID ."', '". $nTmpId ."');\">\n";
                            break;

                        default:                                        // Alles andere default
                            $sStyle2 = "";
                            break;
                    } // switch

                    $sStyle = $sStyleFirst . $sStyle2;
                    HtmlMakeLabel($sText, $sCssClass, $sStyle);
                } // foreach

                HtmlTrClose();
                $nZeile++;                                              // Zeilenzaehler erhoehen
            } // foraech
        }
        HtmlTabHeaderFoot();                                            // Tabelle schliessen
    } // TmpContracts()


//---------------------------------------------------------------------------
//- Name        :   UncompleteContract                                      -
//- Descript    :   Complete Status eines Contracts zuruecksetzen           -
//- Args        :   (int)    $nContrRefId   - Contract DB ID                -
//- Ret-Values  :   (string) $sMsg          - Message bei Fehler            -
//- created     :   31.07.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function UncompleteContract($nContrRefId)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $sMsg = "";                                                     // Messagestring

    $sSqlContract = "   UPDATE  Contracts
                        SET     Completed   = null
                        WHERE   ID = ". $nContrRefId ."
                    ;";
    //ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSqlContract);
        unset($db);

        if ($aDbResult == false)
        {
            ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg .= "Contracts: Problems occurred when saving <br>";
        }
    }
    else
        ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    return $sMsg;
} // UncompleteContract()


//---------------------------------------------------------------------------
//- Name        :   WithdrawnContract                                       -
//- Descript    :   Contract zurueckziehen                                  -
//- Args        :   (int)    $nCwdId    - Contract DB ID                    -
//-                 (string) $sWho      - User                              -
//- Ret-Values  :   (string) $sMsg      - Message bei Fehler                -
//- created     :   27.12.2012 - B. Fischer                                 -
//- change      :    7.09.2015 - B. Fischer                                 -
//-                     - SendEmailAlert() ->                               -
//-                         SetzeContractsMitSameContrIdWithdrawn()         -
//---------------------------------------------------------------------------

function WithdrawnContract($nCwdId, $sWho)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $nDeb = false;                                                  // Debug
    $sMsg = "";                                                     // Messagestring

    $sSqlContract = "   UPDATE  Contracts
                        SET     Withdrawn   = CURRENT_TIMESTAMP,
                                BySo        = '". $_SESSION['whoiswho'] ."'
                        WHERE   ID = ". $nCwdId ."
                    ;";

    if ($nDeb == true)
        ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSqlContract);
        unset($db);

        if ($aDbResult == false)
        {
            ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg .= "Contracts: Problems occurred when saving <br>";
        }
    }
    else
        ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    return $sMsg;
} // WithdrawnContract()


?>
