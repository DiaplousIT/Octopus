<?php

//---------------------------------------------------------------------------
//- Name    :   function.php                                                -
//- Descript:   Div. Funktionen, Tools, Lib....                             -
//- created :   31.10.2012 - A.Bruckardt (aus Ruchi Certificate (von BF) uebernommen-
//- change  :   11.12.2012 - B. Fischer                                     -
//-                 - HtmlHeader()                          zugefuegt       -
//-             17.12.2012 - B. Fischer                                     -
//-                 - HtmlBody()                            geaendert       -
//-             19.12.2012 - B. Fischer                                     -
//-                 - HtmlSubTableEnd()                     geaendert       -
//-                 - HtmlSubTableStart()                   geaendert       -
//-             28.12.2012 - B. Fischer                                     -
//-                 - HtmlHeader()                          geaendert       -
//-              8.01.2013 - B. Fischer                                     -
//-                 - HtmlMakeLabel()                       geaendert       -
//-                 - HtmlBody()                            geaendert       -
//-                 - HtmlHeader()                          geaendert       -
//-             15.01.2013 - B. Fischer                                     -
//-                 - IsValidDateTime()                     zugefuegt       -
//-             16.01.2013 - B. Fischer                                     -
//-                 - GetRegionById()                       zugefuegt       -
//-                 - HtmlBody()                            geaendert       -
//-             17.01.2013 - B. Fischer                                     -
//-                 - HtmlBody()                            geaendert       -
//-             18.01.2013 - A.Bruckardt                                    -
//-                 - GetUserDetailsByUserId                geaendert       -
//-             18.01.2013 - B. Fischer                                     -
//-                 - HtmlTrClose()                         zugefuegt       -
//-                 - HtmlTrOpen()                          zugefuegt       -
//-              8.03.2013 - B. Fischer                                     -
//-                 - GetContractTerms()                    zugefuegt       -
//-             10.04.2013 - B. Fischer                                     -
//-                 - GetCompanyIdByUserId()                zugefuegt       -
//-             25.04.2013 - B. Fischer                                     -
//-                 - GetKndImage()                         zugefuegt       -
//-             26.04.2013 - B. Fischer                                     -
//-                 - HtmlBody()                            geaendert       -
//-             29.04.2013 - B. Fischer                                     -
//-                 - IsValidDateTime()                     geaendert       -
//-              7.05.2013 - B. Fischer                                     -
//-                 - HtmlTabHeader()                       geaendert       -
//-             22.05.2013 - B. Fischer                                     -
//-                 - HtmlBody()                            geaendert       -
//-             31.05.2013 - B. Fischer                                     -
//-                 - HtmlBody()                            geaendert       -
//-              3.06.2013 - B. Fischer                                     -
//-                 - GetGmtTimeDiff()                      zugefuegt       -
//-                 - CalculateTimeDiff()                   zugefuegt       -
//-                 - GetPmscPortDataByContractId()         zugefuegt       -
//-                 - CreateTimestamp()                     zugefuegt       -
//-                 - DiffTime()                            zugefuegt       -
//-             25.06.2013 - B. Fischer                                     -
//-                 - GetExtension()                        zugefuegt       -
//-              8.07.2013 - B. Fischer                                     -
//-                 - GetAnzPricingDetails()                zugefuegt       -
//-             10.07.2013 - B. Fischer                                     -
//-                 - InsertContractLastAction()            zugefuegt       -
//-                 - HtmlBody()                            geaendert       -
//-                 - GetContractLastAction()               zugefuegt       -
//-                 - GetContractLastActionSeenStatus()     zugefuegt       -
//-             11.07.2013 - B. Fischer                                     -
//-                 - GetContractSpecTermsOpenStatus()      zugefuegt       -
//-                 - SOURCE BEAUTYFY DURCHGEFUEHRT                         -
//-             18.07.2013 - B. Fischer                                     -
//-                 - CheckTmpSession()                     zugefuegt       -
//-                 - GetContractTmpShowDatenByContractId() zugefuegt       -
//-                 - GetBerechtigungsID()                  geaendert       -
//-             22.07.2013 - B. Fischer                                     -
//-                 - GetShipnameByContractId()             zugefuegt       -
//-                 - GetCompanyNameById()                  zugefuegt       -
//-             26.07.2013 - B. Fischer                                     -
//-                 - HtmlBody()                            geaendert       -
//-              1.08.2013 - B. Fischer                                     -
//-                 - Date2SearchDate()                     zugefuegt       -
//-                 - GetSecTeamHoursDez()                  zugefuegt       -
//-              7.08.2013 - B. Fischer                                     -
//-                 - GetMailEmpfaengerBestehendenContract();   zugefuegt   -
//-                 - GetMailEmpfaengerNeuerContract();         zugefuegt   -
//-             12.08.2013 - B. Fischer                                     -
//-                 - CopyInvoiceProvisioalToFinal()            zugefuegt   -
//-             13.08.2013 - B. Fischer                                     -
//-                 - GetHoursFromTime()                        zugefuegt   -
//-                 - GetMinutesFromTime()                      zugefuegt   -
//-                 - MakeStdMinString()                        zugefuegt   -
//-                 - WriteInvoiceData()                        zugefuegt   -
//-             14.08.2013 - B. Fischer                                     -
//-                 - CopyInvoiceProvisioalToFinal()            zugefuegt   -
//-             15.08.2013 - B. Fischer                                     -
//-                 - GetContractStatus()                       zugefuegt   -
//-             21.08.2013 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              5.09.2013 - B. Fischer                                     -
//-                 - HtmlTabHeader()                           geaendert   -
//-              9.09.2013 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             12.09.2013 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              2.10.2013 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             17.10.2013 - B. Fischer                                     -
//-                 - CopyPricingToInvoiceProvisional()         geaendert   -
//-                 - SetIssue2Invoice()                        zugefuegt   -
//-                 - InvoicePrint()                            zugefuegt   -
//-             18.10.2013 - B. Fischer                                     -
//-                 - SetIssue2Invoice()                        geaendert   -
//-             21.10.2013 - B. Fischer                                     -
//-                 - ExistProvisionalInvoice()                 geaendert   -
//-                 - GetMailEmpfaengerMrq()                    zugefuegt   -
//-                 - SendInfoMail()                            zugefuegt   -
//-                 - GetContractIdByContractDbId()             zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-             24.10.2013 - B. Fischer                                     -
//-                 - GetTimeSheetData()                        zugefuegt   -
//-             25.10.2013 - B. Fischer                                     -
//-                 - CopyInvoiceProvisioalToFinal()            geaendert   -
//-                 - WriteInvoiceData()                        geaendert   -
//-             29.10.2013 - B. Fischer                                     -
//-                 - PrintDiv()                                zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetContractStatus()                       geaendert   -
//-                 - GetPricingDetails()                       zugefuegt   -
//-              4.11.2013 - B. Fischer                                     -
//-                 - InsertContractLastAction()                geaendert   -
//-                 - GetContractLastAction()                   geaendert   -
//-                 - IsTimeSheetLocked()                       zugefuegt   -
//-              8.11.2013 - B. Fischer                                     -
//-                 - PrintDiv()                                geaendert   -
//-             12.11.2013 - B. Fischer                                     -
//-                 - PrintDiv()                                geaendert   -
//-             14.11.2013 - B. Fischer                                     -
//-                 - GetKndImage()                             geaendert   -
//-                 - GetNoticeHistory()                        zugefuegt   -
//-             26.11.2013 - B. Fischer                                     -
//-                 - GetTermsByCompanyId()                     zugefuegt   -
//-             27.11.2013 - B. Fischer                                     -
//-                 - WriteToDoEntry()                          zugefuegt   -
//-                 - GetRoleByClientId()                       zugefuegt   -
//-              6.12.2013 - B. Fischer                                     -
//-                 - SendContractInfoMail()                    zugefuegt   -
//-             12.12.2013 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             13.12.2013 - B. Fischer                                     -
//-                 - GetExtensionSymbol()                      zugefuegt   -
//-             16.12.2013 - B. Fischer                                     -
//-                 - ExistValidFlagstateReg()                  zugefuegt   -
//-                 - FlagStateRegNeeded()                      zugefuegt   -
//-             18.12.2013 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             16.01.2014 - B. Fischer                                     -
//-                 - GetTermsByCompanyId()                     geaendert   -
//-                 - SendContractInfoMail()                    geaendert   -
//-             20.01.2014 - B. Fischer                                     -
//-                 - CopyInvoiceProvisioalToFinal()            geaendert   -
//-                 - CopyPricingToInvoiceProvisional()         geaendert   -
//-             21.01.2014 - B. Fischer                                     -
//-                 - OpenDb2()                                 zugefuegt   -
//-                 - SaltPassword()                            zugefuegt   -
//-             27.01.2014 - B. Fischer                                     -
//-                 - GetPositionByUserId()                     zugefuegt   -
//-                 - HtmlMakeInputField()                      geaendert   -
//-             28.01.2014 - B. Fischer                                     -
//-                 - ExistTempAccess()                         zugefuegt   -
//-              4.02.2014 - B. Fischer                                     -
//-                 - GetExtensionSymbol()                      geaendert   -
//-             10.02.2014 - B. Fischer                                     -
//-                 - Send2Export()                             zugefuegt   -
//-             12.02.2014 - B. Fischer                                     -
//-                 - InvoicePrint()                            geaendert   -
//-             13.02.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-                 - Send2Export()                             geaendert   -
//-             20.02.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             26.02.2014 - B. Fischer                                     -
//-                 - GetPcaspStammdaten()                      zugefuegt   -
//-                 - GetPcaspVisaDetails()                     zugefuegt   -
//-                 - GetPcaspVaccinationDetails()              zugefuegt   -
//-                 - GetPcaspQualificationDetails()            zugefuegt   -
//-                 - GetPmscFromContractByContractId()         zugefuegt   -
//-              6.03.2014 - B. Fischer                                     -
//-                 - GetPcaspVaccinationDetails()              geaendert   -
//-                 - GetPcaspQualificationDetails()            geaendert   -
//-              7.03.2014 - B. Fischer                                     -
//-                 - GetDefaultPcaspSection10()                zugefuegt   -
//-                 - GetDefaultPcaspQualification()            zugefuegt   -
//-             12.03.2014 - B. Fischer                                     -
//-                 - ExistMissionFolder()                      zugefuegt   -
//-             13.03.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             14.03.2014 - B. Fischer                                     -
//-                 - GetContractDataById()                     zugefuegt   -
//-                 - GetTermsById()                            zugefuegt   -
//-             24.03.2014 - B. Fischer                                     -
//-                 - ExistPostReports()                        zugefuegt   -
//-             25.03.2014 - B. Fischer                                     -
//-                 - GetPersonalContact()                      zugefuegt   -
//-             25.03.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             26.03.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             27.03.2014 - B. Fischer                                     -
//-                 - CopyPricingToInvoiceProvisional()         geaendert   -
//-                 - CopyInvoiceProvisioalToFinal()            geaendert   -
//-              1.04.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             11.04.2014 - B. Fischer                                     -
//-                 - IsAdmHelpButtonEntitled()                 zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-             22.04.2014 - B. Fischer                                     -
//-                 - SendSystemInfoMail()                      zugefuegt   -
//-             28.04.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              6.05.2014 - B. Fischer                                     -
//-                 - GetPcaspSmbDetails()                      geaendert   -
//-              7.05.2014 - B. Fischer                                     -
//-                 - GetLogisticPortNameById()                 zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-              8.05.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              9.05.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             15.05.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             16.05.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             19.05.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             27.05.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             28.05.2014 - B. Fischer                                     -
//-                 - WriteLoginProtokoll()                     geaendert   -
//-             13.06.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             18.06.2014 - B. Fischer                                     -
//-                 - SetIssue2Invoice()                        geaendert   -
//-             19.06.2014 - B. Fischer                                     -
//-                 - HtmlTabHeader()                           geaendert   -
//-              1.07.2014 - B. Fischer                                     -
//-                 - CopyPricingToInvoiceProvisional()         geaendert   -
//-                 - CopyInvoiceProvisioalToFinal()            geaendert   -
//-              5.08.2014 - B. Fischer                                     -
//-                 - GetConcludeWithPricingId()                zugefuegt   -
//-              7.08.2014 - B. Fischer                                     -
//-                 - CreateTimestampPlusDays()                 zugefuegt   -
//-             18.08.2014 - B. Fischer                                     -
//-                 - HtmlHeader()                              geaendert   -
//-             19.08.2014 - B. Fischer                                     -
//-                 - GetPcaspVisaDetails()                     geaendert   -
//-             20.08.2014 - B. Fischer                                     -
//-                 - GetPcaspStammdaten()                      geaendert   -
//-             21.08.2014 - B. Fischer                                     -
//-                 - GetPersonalContact()                      geaendert   -
//-             22.08.2014 - B. Fischer                                     -
//-                 - GetPcaspSmCardDetails()                   zugefuegt   -
//-              3.09.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             22.09.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             23.09.2014 - B. Fischer                                     -
//-                 - GetShipManagerFromContractByContractId()  zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-             24.09.2014 - B. Fischer                                     -
//-                 - GetFlagByID()                             zugefuegt   -
//-             25.09.2014 - B. Fischer                                     -
//-                 - GetOperationsByClientId()                 zugefuegt   -
//-             29.09.2014 - B. Fischer                                     -
//-                 - GetDefaultPcaspSection10()                geloescht   -
//-                 - GetDefaultPcaspQualification()            geloescht   -
//-                 - GetFlagQualificationById()                zugefuegt   -
//-                 - GetPcaspFlagQualification()               zugefuegt   -
//-             30.09.2014 - B. Fischer                                     -
//-                 - HtmlMakeInputField()                      geaendert   -
//-                 - GetPcaspLanguageDetails()                 zugefuegt   -
//-             01.10.2014 - B. Fischer                                     -
//-                 - GetQualiTypStamm()                        zugefuegt   -
//-             02.10.2014 - B. Fischer                                     -
//-                 - ZipFile()                                 zugefuegt   -
//-             13.10.2014 - B. Fischer                                     -
//-                 - ShowSystemMsg()                           zugefuegt   -
//-                 - InsertContractNotice()                    zugefuegt   -
//-             14.10.2014 - B. Fischer                                     -
//-                 - ShowUserMsg()                             geaendert   -
//-             20.10.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             21.10.2014 - B. Fischer                                     -
//-                 - GetInvPart()                              zugefuegt   -
//-             22.10.2014 - B. Fischer                                     -
//-                 - GetFinalInvoiceIdByContractRefId()        zugefuegt   -
//-              5.11.2014 - B. Fischer                                     -
//-                 - ConvertStr()                              zugefuegt   -
//-                 - IsFinalInvoiceLocked()                    zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetProvisionalInvoiceIdByContractRefId()  zugefuegt   -
//-              7.11.2014 - B. Fischer                                     -
//-                 - GetNewPcaspFlagQualification()            zugefuegt   -
//-                 - GetPcaspStammdaten()                      geaendert   -
//-             10.11.2014 - B. Fischer                                     -
//-                 - CreateTimestampPlusDays()                 geaendert   -
//-                 - CreateTimestamp()                         geaendert   -
//-             13.11.2014 - B. Fischer                                     -
//-                 - GetPcaspStammdaten()                      geaendert   -
//-             20.11.2014 - B. Fischer                                     -
//-                 - SendContractInfoMail()                    geaendert   -
//-                 - GetContractDataById()                     geaendert   -
//-             24.11.2014 - B. Fischer                                     -
//-                 - GetContractViaPorts()                     zugefuegt   -
//-              9.12.2014 - B. Fischer                                     -
//-                 - GetMenuID()                               geaendert   -
//-             17.12.2014 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              5.01.2015 - B. Fischer                                     -
//-                 - HtmlEmptyTabColums()                      geaendert   -
//-                                                                         -
//-              6.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-              7.01.2014 - B. Fischer                                     -
//-                 - sqlPrepareDate()                          zugefuegt   -
//-             12.01.2015 - B. Fischer                                     -
//-                 - HtmlHeader()                              geaendert   -
//-             15.01.2015 - B. Fischer                                     -
//-                 - GetDefaultPcaspSection10()        aus LIB entfernt    -
//-                 - GetDefaultPcaspQualification()    aus LIB entfernt    -
//-                 - OpenDb2()                         aus LIB entfernt    -
//-             22.01.2015 - B. Fischer                                     -
//-                 - GetPmscNameById()                         zugefuegt   -
//-             30.01.2015 - B. Fischer                                     -
//-                 - HtmlLeerTd()                              geaendert   -
//-                 - HtmlBody()                                geaendert   -
//-              5.03.2015 - B. Fischer                                     -
//-                 - IsContractUrgent()                        zugefuegt   -
//-                 - SendContractInfoMail()                    geaendert   -
//-             24.03.2015 - B. Fischer                                     -
//-                 - RemoveSingleQuotation()                   geaendert   -
//-             10.06.2015 - B. Fischer                                     -
//-                 - GetUserLoginNameById()                    geaendert   -
//-             11.06.2015 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             22.06.2015 - B. Fischer                                     -
//-                 - GetBestPrice()                            zugefuegt   -
//-                 - GetAllPricingsByContractRefId()           zugefuegt   -
//-              6.07.2015 - B. Fischer                                     -
//-                 - GetEmailDataById()                        zugefuegt   -
//-              7.07.2015 - B. Fischer                                     -
//-                 - SendEmailAlert()                          zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-             28.07.2015 - B. Fischer                                     -
//-                 - ExistProvisionalInvoice() zu ExistFinalInvoice()      -
//-                         umgebaut.                                       -
//-                 - CopyPricingToInvoiceProvisional() deaktiviert         -
//-             29.07.2015 - B. Fischer                                     -
//-                 - SelectTaxExemption()                      zugefuegt   -
//-             10.08.2015 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             11.08.2015 - B. Fischer                                     -
//-                 - IsFinalInvoiceApproved()                  zugefuegt   -
//-                 - InvoicePrint()                            geaendert   -
//-                 - SetIssue2Invoice()                        geaendert   -
//-                 - SendEmailAlert()                          geaendert   -
//-                 - GetFileNameIntro()                        zugefuegt   -
//-             17.08.2015 - B. Fischer                                     -
//-                 - GetContractedPricingIdByContractDbId()    zugefuegt   -
//-             18.08.2015 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             19.08.2015 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-              7.09.2015 - B. Fischer                                     -
//-                 - CorrectPathName()                         zugefuegt   -
//-                 - GetMailEmpfaengerInvoice()                zugefuegt   -
//-                 - GetInternalRefNoByContractDbId()          zugefuegt   -
//-                 - SendEmailAlert()                          geaendert   -
//-                 - GetMailEmpfaengerNeuerContract()          geaendert   -
//-             14.09.2015 - B. Fischer                                     -
//-                 - GetMailEmpfaengerNeuerContract()          geaendert   -
//-             24.09.2015 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             30.09.2015 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-              5.10.2015 - B. Fischer                                     -
//-                 - SetIssue2Invoice()                        geaendert   -
//-              8.10.2015 - B. Fischer                                     -
//-                 - GetFlagstateReq()                         zugefuegt   -
//-             29.10.2015 - B. Fischer                                     -
//-                 - SendContractInfoMail()                    geaendert   -
//-              2.11.2015 - B. Fischer                                     -
//-                 - GetFilesFromDir()                         geaendert   -
//-              6.11.2015 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetContractIdsBySCNo()                    zugefuegt   -
//-             12.11.2015 - B. Fischer                                     -
//-                 - GetCharterer()                            zugefuegt   -
//-                 - GetChartererById()                        zugefuegt   -
//-              9.12.2015 - B. Fischer                                     -
//-                 - GetUserDetailsByUserId()                  geaendert   -
//-             14.01.2016 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              9.02.2016 - B. Fischer                                     -
//-                 - GetWerbungByRole()                        zugefuegt   -
//-              5.03.2016 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             19.09.2016 - B. Fischer                                     -
//-                 - Date2SearchDate()                         geaendert   -
//-                 - GetHoursFromTime()                        geaendert   -
//-                 - GetMinutesFromTime()                      geaendert   -
//-                 - sqlPrepareDate()                          geaendert   -
//-             20.09.2016 - B. Fischer                                     -
//-                 - GetContractRefIdByContractId()            geaendert   -
//-                 - GetGuardconSpecialData()                  zugefuegt   -
//-             12.11.2016 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             26.01.2017 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             25.04.2017 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             27.04.2017 - B. Fischer                                     -
//-                 - GetDateCreateContract()                   zugefuegt   -
//-                 - GetScnoByContractId()                     zugefuegt   -
//-              2.05.2017 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-              8.05.2017 - B. Fischer                                     -
//-                 - GetGuardconSpecialData()                  geaendert   -
//-              5.10.2017 - B. Fischer                                     -
//-                 - WriteLoginProtokoll()                     geaendert   -
//-              6.10.2017 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             11.10.2017 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             12.10.2017 - B. Fischer                                     -
//-                 - HtmlTabHeader()                           geaendert   -
//-             16.10.2017 - B. Fischer                                     -
//-                 - HtmlMakeInputField()                      geaendert   -
//-             18.10.2017 - B. Fischer                                     -
//-                 - GetWeaponSN()                             zugefuegt   -
//-                 - ExistWeaponSN()                           zugefuegt   -
//-             16.11.2017 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             23.11.2017 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetGuardconAdrBox3()                      zugefuegt   -
//-             24.11.2017 - B. Fischer                                     -
//-                 - GetChartererById()                        geaendert   -
//-             29.11.2017 - B. Fischer                                     -
//-                 - CalculateTimeDiff()                       geaendert   -
//-              5.01.2018 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-              8.01.2018 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-                 - HtmlBody()                                geaendert   -
//-             10.01.2018 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetAdmHtmlTexte()                         zugefuegt   -
//-                 - GetNewsUnSeen()                           zugefuegt   -
//-                 - IsNewSeen()                               zugefuegt   -
//-             12.01.2018 - B. Fischer                                     -
//-                 - IsNewSeen()                               geaendert   -
//-             18.01.2018 - B. Fischer                                     -
//-                 - GetDepotPmscId()                          zugefuegt   -
//-                 - GetPcaspStammdaten()                      geaendert   -
//-             24.01.2018 - B. Fischer                                     -
//-                 - IsWithoutPmsc()                           zugefuegt   -
//-             25.01.2018 - B. Fischer                                     -
//-                 - IsWithoutPmsc()                           geaendert   -
//-              5.02.2018 - B. Fischer                                     -
//-                 - CalculateTimeDiff()                       geaendert   -
//-              6.02.2018 - B. Fischer                                     -
//-                 - GetPcaspStammdaten()                      geaendert   -
//-              3.02.2018 - B. Fischer                                     -
//-                 - IsWithoutPmsc()                           geaendert   -
//-             20.03.2018 - B. Fischer                                     -
//-                 - HtmlMakeInputField()                      geaendert   -
//-                 - GetPmscIdByContractId()                   zugefuegt   -
//-             26.04.2018 - B. Fischer                                     -
//-                 - GetGuardconAdrBox3IdByContractId()        zugefuegt   -
//-              3.05.2018 - B. Fischer                                     -
//-                 - GetGuardconAdrBox20()                     zugefuegt   -
//-              7.05.2018 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-              8.05.2018 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             20.06.2018 - B. Fischer                                     -
//-                 - GetAccess4()                              geaendert   -
//-              9.07.2018 - B. Fischer                                     -
//-                 - GetChartererById()                        geaendert   -
//-             17.07.2018 - B. Fischer                                     -
//-                 - GetFinalInvoiceIdByContractRefId()        geaendert   -
//-             27.09.2018 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             11.12.2018 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             20.03.2019 - B. Fischer                                     -
//-                 - SplitEmailAdress()                        zugefuegt   -
//-              9.04.2019 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetMfPcaspDokuData()                      zugefuegt   -
//-             16.04.2019 - B. Fischer                                     -
//-                 - GetPcaspIntQualiApprovedFlag()            zugefuegt   -
//-             17.04.2019 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             29.04.2019 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-              2.05.2019 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-                 - AddAlertEmailCopyTo()                     zugefuegt   -
//-              3.05.2019 - B. Fischer                                     -
//-                 - GetAlertEmailCopyAdress()                 geaendert   -
//-                 - DeleteDoubleEmailAdr()                    zugefuegt   -
//-             16.05.2019 - B. Fischer                                     -
//-                 - GetCompanyIdByContractId()                zugefuegt   -
//-             21.05.2019 - B. Fischer                                     -
//-                 - ExistFinalInvoice()                       geaendert   -
//-              1.07.2019 - B. Fischer                                     -
//-                 - GetOceanRegionByContractId()              zugefuegt   -
//-              3.07.2019 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-             10.07.2019 - B. Fischer                                     -
//-                 - GetTermsByCompanyId()                     geaendert   -
//-             28.08.2019 - B. Fischer                                     -
//-                 - GetShipManagerOceanRegionBySmId()         zugefuegt   -
//-              9.09.2019 - B. Fischer                                     -
//-                 - GetPmscOceanRegionByClientId()            zugefuegt   -
//-                 - HtmlBody()                                geaendert   -
//-             22.10.2019 - B. Fischer                                     -
//-                 - SelectPaymentDue()                        zugefuegt   -
//-             11.11.2019 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-             14.11.2019 - B. Fischer                                     -
//-                 - ChangeDegreeSign()                        geaendert   -
//-             10.02.2020 - B. Fischer                                     -
//-                 - SendEmailAlert()                          geaendert   -
//-                 - ExistFinalInvoice()                       geaendert   -
//-              5.03.2020 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//-                 - GetExtensionSymbol()                      geaendert   -
//-             25.03.2020 - B. Fischer                                     -
//-                 - HtmlBody()                                geaendert   -
//---------------------------------------------------------------------------

/* In dieser Lib enthaltene Funktionen

AddAlertEmailCopyTo();
CalculateTimeDiff();
ChangeDegreeSign();
CheckTmpSession();
CheckSession();
ConvertCR2HtmlCR();
ConvertCR2JsCR();
ConvertStr();
ConvertStr2JsStr();
CorrectPathName();
CreateTimestamp();
CreateTimestampPlusDays();
Date2SearchDate();
DeleteDoubleEmailAdr();
DiffTime();
ExistFinalInvoice();
ExistMissionFolder();
ExistPostReports();
ExistTempAccess();
ExistValidFlagstateReg();
ExistWeaponSN();
FlagStateRegNeeded();
GetAccess4();
GetAlertEmailCopyAdress();
GetAllPricingsByContractRefId();
GetAnzahlFalseLogins();
GetAnzPricingDetails();
GetBestPrice();
GetBerechtigungsID();
GetCharterer();
GetChartererById();
GetCompanyIdByContractId();
GetCompanyNameById();
GetCompanyIdByUserId();
GetConcludeWithPricingId();
GetConfig();
GetContractDataById();
GetContractedPricingIdByContractDbId();
GetContractIdByContractDbId();
GetContractIdsBySCNo();
GetContractLastAction();
GetContractLastActionSeenStatus();
GetContractRefIdByContractId();
GetContractSpecTermsOpenStatus();
GetContractStatus();
GetContractTerms();
GetContractTmpShowDatenByContractId();
GetContractViaPorts();
GetDateCreateContract();
GetDepotPmscId();
GetEmailDataById();
GetExtension();
GetExtensionSymbol();
GetFileNameIntro();
GetFilesFromDir();
GetFinalInvoiceIdByContractRefId();
GetFlagByID();
GetFlagQualificationById();
GetFlagstateReq();
GetGuardconAdrBox3();
GetGuardconAdrBox20();
GetGuardconAdrBox3IdByContractId();
GetAdmHtmlTexte();
GetInternalRefNoByContractDbId();
GetMfPcaspDokuData();
GetPcaspFlagQualification();
GetPcaspIntQualiApprovedFlag();
GetProvisionalInvoiceIdByContractRefId();
GetGmtTimeDiff();
GetGroupByUserId();
GetGuardconSpecialData();
GetHoursFromTime();
GetInvPart();
GetKndImage();
GetLogisticPortNameById();
GetMailEmpfaengerBestehendenContract();
GetMailEmpfaengerInvoice();
GetMailEmpfaengerMrq();
GetMailEmpfaengerNeuerContract();
GetMenuAccess();
GetMenuDataFromDb();
GetMenuID();
GetMinutesFromTime();
GetNewPcaspFlagQualification();
GetNewsUnSeen();
GetNoticeHistory();
GetOceanRegionByContractId();
GetOperationsByClientId();
GetPcaspLanguageDetails();
GetPcaspQualificationDetails();
GetPcaspSmbDetails();
GetPcaspSmCardDetails();
GetPcaspStammdaten();
GetPcaspVaccinationDetails();
GetPcaspVisaDetails();
GetPersonalContact();
GetPmscFromContractByContractId();
GetPmscIdByContractId();
GetPmscNameById();
GetPmscOceanRegionByClientId();
GetPmscPortDataByContractId();
GetPositionByUserId();
GetPricingDetails();
GetQualiTypStamm();
GetRandFilename();
GetRegionById();
GetRoleByClientId();
GetScnoByContractId();
GetSecTeamHoursDez();
GetShipManagerFromContractByContractId();
GetShipManagerOceanRegionBySmId();
GetShipnameByContractId();
GetTimeSheetData();
GetTermsByCompanyId();
GetTermsById();
GetUniqueFile();
GetUserDetailsByUserId();
GetUserLoginNameById();
GetUserNameById();
GetUserRoleByUserId();
GetWeaponSN();
GetWerbungByRole();
HtmlBody();
HtmlBodyFoot();
HtmlEmptyTabColums();
HtmlFoot();
HtmlHeader();
HtmlLeerTd();
HtmlMakeInputField();
HtmlMakeLabel();
HTMLSpaceline();
HtmlSubTableStart();
HtmlSubTableEnd();
HtmlTabHeader();
HtmlTabHeaderFoot();
HtmlTrClose();
HtmlTrOpen();
InvoicePrint();
InsertContractLastAction();
InsertContractNotice();
IsAdmHelpButtonEntitled();
IsContractUrgent();
IsFinalInvoiceApproved();
IsFinalInvoiceLocked();
IsNewSeen();
IsValidDateTime();
IsWithoutPmsc();
MakeStdMinString();
MarkUserMessageAsRead();
PrintDiv();
RemoveSingleQuotation();
RoleId2Text();
SaltPassword();
SecureInput();
SelectPaymentDue();
SelectTaxExemption();
SendContractInfoMail();
SendEmailAlert();
SendInfoMail();
Send2Export();
SendSystemInfoMail();
SetIssue2Invoice();
ShowArray();
ShowSystemMsg();
ShowUserMsg();
SplitEmailAdress();
sqlPrepareDate();
SystemOeffnen();
SystemSperren();
WriteLoginProtokoll();
WriteStProt();
WriteToDoEntry();
ZipFile();
*/



//---
//- LIB Funktionen ----------------------------------------
//---




//---------------------------------------------------------------------------
//- Name        :   AddAlertEmailCopyTo                                     -
//- Descript    :   Alert eMail Copy Adresse an Adressstring anhaengen      -
//- Args        :   (string) $sEmailAdr     - eMail Adresse                 -
//-                 (int)    $nContrRefId   - Contract DB ID                -
//- Ret-Values  :   (string) $sEmailAdr     - eMail Adresse inkl. AlertCopy -
//- created     :    2.05.2019 - B. Fischer                                 -
//- change      :    3.05.2019 - B. Fischer                                 -
//-                     - GetAlertEmailCopyAdress() eingebunden             -
//---------------------------------------------------------------------------

function AddAlertEmailCopyTo($sEmailAdr, $nContrRefId)
{
    $nDefIdx        = 1;                                            // Default Index
    $aEmailData     = [];                                      // eMail Data Array
    $aAccEmailData  = [];                                      // Access eMail Data Array
    $sSql           = " SELECT      c.IMO           AS  IMO
                                    , c.CompanyID   AS  CompanyID
                                    , v.ID          AS  VesselID
                        FROM        Contracts       AS  c
                        LEFT JOIN   lov_vessels     AS  v   ON  v.IMO = c.IMO
                        WHERE       c.ID = ". $nContrRefId ."
                    ;";                                                 // Query String
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();                                             // Neues DB Object
    $aData  = $db->GetDBAssoc($sSql);                               // Query
    unset($db);                                                     // DB Object zerstoeren

    $aEmailData = GetAlertEmailCopyAdress($aData[$nDefIdx]['CompanyID'], $aData[$nDefIdx]['VesselID']);

    if ($aEmailData[$nDefIdx]['Access4CompanyID'] != "")
        $aAccEmailData = GetAlertEmailCopyAdress($aEmailData[$nDefIdx]['Access4CompanyID'], $aData[$nDefIdx]['VesselID']);

    if ($aEmailData[$nDefIdx]['eMailAlertCopy'] != "")              // eMail Adresse vorhanden
    {
        $sEmailAdr = trim((string) $sEmailAdr);                              // Fuehrende und Folgende Blanks entfernen

        if (($nPos = strrpos($sEmailAdr, ';', -1)) != (strlen($sEmailAdr) - 1)) // Letztes Zeichen kein ;
            $sEmailAdr .= ";";                                                  // ; anhaengen

        $sEmailAdr  .= $aEmailData[$nDefIdx]['eMailAlertCopy'];     // Alert Copy Empfaenger anhaengen
    }

    if ($aAccEmailData[$nDefIdx]['eMailAlertCopy'] != "")           // eMail Adresse vorhanden
    {
        $sEmailAdr = trim((string) $sEmailAdr);                              // Fuehrende und Folgende Blanks entfernen

        if (($nPos = strrpos($sEmailAdr, ';', -1)) != (strlen($sEmailAdr) - 1)) // Letztes Zeichen kein ;
            $sEmailAdr .= ";";                                                  // ; anhaengen

        $sEmailAdr  .= $aAccEmailData[$nDefIdx]['eMailAlertCopy'];  // Alert Copy Empfaenger anhaengen
    }

    return $sEmailAdr;                                              // Empfaenger Liste inkl. Alert Copy
} // AddAlertEmailCopyTo()


//---------------------------------------------------------------------------
//- Name        :   CalculateTimeDiff                                       -
//- Descript    :   Berechnen der On Board Zeit mit einbeziehen der         -
//-                     unterschiedlichen Zeitzonen                         -
//- Args        :   (string) $sBoardingDate     - Boarding Datum            -
//-                 (string) $sBoardingTime     - Boarding Uhrzeit          -
//-                 (string) $sDropOffDate      - Dropoff Datum             -
//-                 (string) $sDropOffTime      - Dropoff Uhrzeit           -
//-                 (array)  $aGmtTimes         - GMT Zeitdifferenzen       -
//-                 (bool)   $bOnlyDay          - Berechnung nur Tage       -
//- Ret-Values  :   (array)  $aOnBoardTime      - Array mit Std + Min       -
//- created     :   20.12.2012 - B. Fischer                                 -
//- change      :   29.11.2017 - B. Fischer                                 -
//-                     - Wenn Time fehlt, mit 0 belegen                    -
//-                  5.02.2018 - B. Fischer                                 -
//-                     - $bOnlyDay zugefuegt                               -
//---------------------------------------------------------------------------

function CalculateTimeDiff($sBoardingDate, $sBoardingTime, $sDropOffDate, $sDropOffTime, $aGmtTimes = [], $bOnlyDay = false)
{
    $nDeb = 0;
    $aOnBoardTime = [];

    if ($nDeb == 1)
    {
        printf("sBoardingDate=(%s), sBoardingTime=(%s), BoardingGMT=(%s)<br>\n", $sBoardingDate, $sBoardingTime, $aGmtTimes['GmtBoarding']);
        printf("sDropOffDate=(%s), sDropOffTime=(%s), BoardingGMT=(%s)<br><br>\n", $sDropOffDate, $sDropOffTime, $aGmtTimes['GmtDropoff']);
    }

    $sDropOffTime  = $sDropOffTime  == "" ? "00:00" : $sDropOffTime;
    $sBoardingTime = $sBoardingTime == "" ? "00:00" : $sBoardingTime;

    if ((is_countable($aGmtTimes) ? count($aGmtTimes) : 0) == 0)
        $aBoardingTimestamp = CreateTimestamp($sBoardingDate, $sBoardingTime, 0);                           // Timestamp erzeugen
    else
        $aBoardingTimestamp = CreateTimestamp($sBoardingDate, $sBoardingTime, $aGmtTimes['GmtBoarding']);   // Timestamp erzeugen

    $sBoardingMk = $aBoardingTimestamp['Time'] - $aBoardingTimestamp['Diff'];                               // Boarding Timestamp

    if ($nDeb == 1)
    {
        printf("sBoardingMk =(%s)<br><br>\n", $sBoardingMk);
        ProtocN("LIB: BoardingDate",  date('d.m.Y H:i:s', $sBoardingMk), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }

    if ((is_countable($aGmtTimes) ? count($aGmtTimes) : 0) == 0)
        $aDropOffTimestamp  = CreateTimestamp($sDropOffDate, $sDropOffTime, 0);                             // Timestamp erzeugen
    else
        $aDropOffTimestamp  = CreateTimestamp($sDropOffDate, $sDropOffTime, $aGmtTimes['GmtDropoff']);      // Timestamp erzeugen

    $sDropOffMk = $aDropOffTimestamp['Time'] - $aDropOffTimestamp['Diff'];                                  // Dropoff Timestamp

    if ($nDeb == 1)
    {
        printf("sDropOffMk =(%s)<br><br>\n", $sDropOffMk);
        ProtocN("LIB: DropOffDate",  date('d.m.Y H:i:s', $sDropOffMk), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }

    $sDiff = $sDropOffMk - $sBoardingMk;                                    // Differenz

    $aDiffTime = DiffTime($sDiff);                                          // Differenz in Std + Min zerlegen

    if ($nDeb == 1)
        DebugArray($aDiffTime, "aDiffTime");

    if ($bOnlyDay == false)                                                 // OnBoard Time in Std + Min
    {
        $aOnBoardTime['Min'] = $aDiffTime['min'];                               // Array mit Min fuellen
        $aOnBoardTime['Std'] = $aDiffTime['std'] + ($aDiffTime['tag'] * 24);    // Array mit Std fuellen
        $aOnBoardTime['Tag'] = 0;
    }
    else                                                                    // OnBoard Time nur in Tage
    {
        $aOnBoardTime['Tag'] = $aDiffTime['tag'];                           // Array mit Tage fuellen
    }

    if ($nDeb == 1)
        printf("<br><br>Differenz: Stunden=(%s), Minuten=(%s), Tage=(%s)<br><br>\n", $aOnBoardTime['Std'], $aOnBoardTime['Min'], $aOnBoardTime['Tag']);

    return $aOnBoardTime;                                                   // Array mit Std + Min zurueck
} // CalculateTimeDiff()


//---------------------------------------------------------------------------
//- Name        :   ChangeDegreeSign                                        -
//- Descript    :   Sucht und tauscht in einem String das Degree            -
//-                     gegen die HTML Version des Zeichens aus             -
//-                     zurechtbiegen                                       -
//- Args        :   (string) $sString               - String mit Sonderzeich.-
//- Ret-Values  :   (string) $sTxta.$sTxtb.$sTxtc   - String mit HTML Zeichen-
//- created     :   14.11.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ChangeDegreeSign($sString)
{
    $sTxta = null;
    $sTxtb = null;
    $sTxtc = null;
    $sDegreeHtml = "&deg;";

    for ($nPos = 0; $nPos < strlen((string) $sString); $nPos++)
    {
        $byte = substr((string) $sString, $nPos);

        if ((ord($byte) == 194) &&
            (ord(substr((string) $sString, ($nPos + 1))) == 176))
        {
            $sTxta = substr((string) $sString, 0, $nPos);
            $sTxtb = $sDegreeHtml;
            $sTxtc = substr((string) $sString, ($nPos + 2));
            $nPos++;
        }
    } // for

    return $sTxta.$sTxtb.$sTxtc;
} // ChangeDegreeSign()


//---------------------------------------------------------------------------
//- Name        :   CheckTmpSession                                         -
//- Descript    :   SESSION Parameter fuer eine Temporaere Session          -
//-                     zurechtbiegen                                       -
//-                 Die Standard CheckSession wird nach dieser Funktion     -
//-                 aufgerufen.                                             -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   18.07.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function CheckTmpSession()
{
    if (!isset($_SESSION['look_this']))
        header("Location:login.php");

    if ($_SESSION['look_this'] != "9tXci.!42MRQ")
        header("Location:login.php");

    $_SESSION['whoiswho'] = GetUserLoginNameById($_SESSION['myid']);
} // CheckTmpSession()


//---------------------------------------------------------------------------
//- Name        :   CheckSession                                            -
//- Descript    :   SESSION Parameter ueberpruefen                          -
//-                 Diese Funktion sollte zur Absicherung in jedem php File -
//-                 dieses Projektes aufgerufen werden.                     -
//-                 Sind die notwendigen Session Parameter nicht vorhanden  -
//-                 oder nicht korrekt, dann wird ein neues Login ein-      -
//-                 gefordert.                                              -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   (string) $sUserGroup - Benutergruppe des Users          -
//- created     :   20.12.2009 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function CheckSession()
{
    $nDefIdx = 1;

    if (!isset($_SESSION['look_this']))
    {
        header("Location:login.php");
    }

    if ($_SESSION['look_this'] != "9tXci.!42MRQ")
    {
        header("Location:login.php");
    }

    if (!isset($_SESSION['whoiswho']))
    {
        header("Location:login.php");
    }


//---
//- Rechtsstatus
//---
    $sSql = "   SELECT  User_ID,
                        position
                FROM    lov_user
                WHERE   LoginName='". $_SESSION['whoiswho'] ."';";
    $db     = new db();
    $aData  = $db->GetDBAssoc($sSql);

    if ($db->num_rows() == 0)
    {
        header("Location:login.php");
    }

    $sUserGroup             = $aData[$nDefIdx]['position'];
    $_SESSION['UID']        = $aData[$nDefIdx]['User_ID'];
    $_SESSION['Group']      = $aData[$nDefIdx]['position'];

    $sSql = "   SELECT      b.*
                FROM        Berechtigungen AS b
                LEFT JOIN   lov_user AS u ON LoginName = '". $_SESSION['whoiswho'] ."'
                WHERE       b.UserID=u.User_ID
                ORDER BY    MenuID
            ;";
    $aDbData = $db->GetDBAssoc($sSql);                              // fetch_db_array
    unset($db);
    $_SESSION['Auth'] = $aDbData;

    return $sUserGroup;
} // CheckSession()


//---------------------------------------------------------------------------
//- Name        :   ConvertCR2HtmlCR                                        -
//- Descript    :   Umwandeln eines Textstrings mit CR + LF in ein          -
//-                 HTML faehiges CR + LF (<BR>)                            -
//- Example     :   sHtmlString = ConvertCR2HtmlCR($sPhpString);            -
//- Args        :   (string)  $sText    - PHP String Format                 -
//- Ret-Values  :   (string)  $sText    - Html String Format                -
//- created     :    4.09.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ConvertCR2HtmlCR($sText)
{
    $aOrder = (["\r\n", "\n", "\r"]);                  // Filterarray mit Zeilenumbruechen erzeugen
    $sText = str_replace($aOrder, "<BR>", (string) $sText);          // Zeilenumbrueche in HTML Format umsetzen
    return $sText;
} // ConvertCR2HtmlCR()


//---------------------------------------------------------------------------
//- Name        :   ConvertCR2JsCR                                          -
//- Descript    :   Umwandeln eines Textstrings mit CR + LF in ein          -
//-                 JavaScript faehiges CR + LF                             -
//-                 JS lehnt den Text sonst "unterminated String" ab        -
//- Example     :   sJsString = ConvertCR2JsCR($sPhpString);                -
//- Args        :   (string)  $sText    - PHP String Format                 -
//- Ret-Values  :   (string)  $sText    - JavaScript String Format          -
//- created     :   11.11.2010 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ConvertCR2JsCR($sText)
{
    $aOrder = (["\r\n", "\n", "\r"]);                  // Filterarray mit Zeilenumbruechen erzeugen
    $sText = str_replace($aOrder, "\\n", (string) $sText);           // Zeilenumbrueche in JS Format umsetzen
    return $sText;
} // ConvertCR2JsCR()


//---------------------------------------------------------------------------
//- Name        :   ConvertStr                                              -
//- Descript    :   Umwandeln von Sonderzeichen, die zu Problemen fuehren   -
//- Args        :   (string)  $sText    - PHP String Format                 -
//- Ret-Values  :   (string)  $sText    - String mit gefilterten Sonderz.   -
//- created     :   20.12.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ConvertStr($sText)
{
    $aOrder = (["'", "\""]);                           // Filterarray erzeugen
    $sText = str_replace($aOrder, '', (string) $sText);              // Zeichen loeschen
    return $sText;
} // ConvertStr()


//---------------------------------------------------------------------------
//- Name        :   ConvertStr2JsStr                                        -
//- Descript    :   Umwandeln von Sonderzeichen, die im JS zu Problemen     -
//-                 fuehren                                                 -
//-                 JS lehnt den Text sonst "unterminated String" ab        -
//- Example     :   sJsString = ConvertStr2JsStr($sPhpString);              -
//- Args        :   (string)  $sText    - PHP String Format                 -
//- Ret-Values  :   (string)  $sText    - JavaScript String Format          -
//- created     :   11.03.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ConvertStr2JsStr($sText)
{
    $aOrder = (["'", "\""]);                           // Filterarray erzeugen
    $sText = str_replace($aOrder, '', (string) $sText);              // Zeichen loeschen
    return $sText;
} // ConvertStr2JsStr()


//---------------------------------------------------------------------------
//- Name        :   CorrectPathName                                         -
//- Descript    :   Korrekte Schreibweise des Pathname                      -
//- Args        :   (string) $sPath         - Pathname                      -
//- Ret-Values  :   (string) $sPath         - Pathname                      -
//- created     :    7.09.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function CorrectPathName($sPath)
{
    $nLen = strlen((string) $sPath);
    $nPos = strripos((string) $sPath,"/") + 1;

    if ($nLen != $nPos)
        $sPath .= "/";

    return $sPath;
} // CorrectPathName()


//---------------------------------------------------------------------------
//- Name        :   CreateTimestamp                                         -
//- Descript    :   Erzeugen eines Timestamp aus uebergebenem               -
//-                     Datum / Uhrzeit / Diff zu GMT                       -
//- Args        :   (string) $sDate         - Datum                         -
//-                 (string) $sTime         - Uhrzeit                       -
//-                 (int)    $nGmtDiff      - Diff zu GMT                   -
//- Ret-Values  :   (array)  $aTimeStamp    - Array Timestamps (Time+Diff)  -
//- created     :   20.12.2012 - B. Fischer                                 -
//- change      :   10.11.2014 - B. Fischer                                 -
//-                     - Zeiten immer in Winterzeit berechnen              -
//---------------------------------------------------------------------------

function CreateTimestamp($sDate, $sTime, $nGmtDiff)
{
    $aTimeStamp = [];
    if ($sDate == "")                                               // Wenn kein Datum angegeben
        return false;                                               //      mit Fehler zurueck

    $aDate = explode(".", (string) $sDate, 3);                               // Datumstring zerlegen
    $aTime = explode(":", (string) $sTime, 2);                               // Zeitstring zerlegen
    $nMESZ = 0; //$nTestMESZ == 1 ? 0 : $nTestMESZ;
    $nGmtDiffSekunden = (($nGmtDiff * 60) * 60);                                            // Differenz in Sek
    $date = new DateTime($aDate[2]."-".($aDate[1] - 1)."-". $aDate[0]." ".$aTime[0].":". $aTime[1]);
    $aTimeStamp['Time'] = $date->getTimestamp();                    // Date + Time in Array
    $aTimeStamp['Diff'] = $nGmtDiffSekunden;                        // Differenz in Array
    return $aTimeStamp;                                             // Array zurueck
} // CreateTimestamp()


//---------------------------------------------------------------------------
//- Name        :   CreateTimestampPlusDays                                 -
//- Descript    :   Erzeugen eines Timestamp aus uebergebenem               -
//-                     Datum / Uhrzeit / Diff zu GMT * Anz. Tage zum Datum -
//- Args        :   (string) $sDate         - Datum                         -
//-                 (string) $sTime         - Uhrzeit                       -
//-                 (int)    $nGmtDiff      - Diff zu GMT                   -
//-                 (int)    $nPlusDays     - Anzahl Tage (optional)        -
//- Ret-Values  :   (array)  $aTimeStamp    - Array Timestamps (Time+Diff)  -
//- created     :   20.12.2012 - B. Fischer                                 -
//- change      :   10.11.2014 - B. Fischer                                 -
//-                     - Zeiten immer in Winterzeit berechnen              -
//---------------------------------------------------------------------------

function CreateTimestampPlusDays($sDate, $sTime, $nGmtDiff, $nPlusDays = 0)
{
    $aTimeStamp = [];
    if ($sDate == "")                                               // Wenn kein Datum angegeben
        return false;                                               //      mit Fehler zurueck

    $aDate = explode(".", (string) $sDate, 3);                               // Datumstring zerlegen
    $aTime = explode(":", (string) $sTime, 2);                               // Zeitstring zerlegen
    $nTestMESZ = date('I', mktime($aTime[0], $aTime[1], 0, $aDate[1], ($aDate[0] + $nPlusDays), $aDate[2]));
    $nMESZ = $nTestMESZ == 1 ? 0 : $nTestMESZ;
    $nGmtDiffSekunden = (($nGmtDiff * 60) * 60);                                            // Differenz in Sek
    $sMkTime = mktime($aTime[0], $aTime[1], 0, $aDate[1], ($aDate[0] + $nPlusDays), $aDate[2], $nMESZ);     // Date + Time Timestamp umwandeln
    $aTimeStamp['Time'] = $sMkTime;                                 // Date + Time in Array
    $aTimeStamp['Diff'] = $nGmtDiffSekunden;                        // Differenz in Array
    return $aTimeStamp;                                             // Array zurueck
} // CreateTimestampPlusDays()


//---------------------------------------------------------------------------
//- Name        :   Date2SearchDate                                         -
//- Descript    :   Umwandeln eines Datums in eine numerische Suchform      -
//- Beispiel    :   $sSearchDate = Date2SearchDate($sDate)                  -
//-                     Wandelt das $sDate (01.02.2013) um zu               -
//-                     $sSearchDate (20130201)                             -
//- Args        :   (string) $sDate         - Datum                         -
//- Ret-Values  :   (string) $sSearchDate   - numerisches Datum             -
//- created     :    1.08.2013 - B. Fischer                                 -
//- change      :   19.09.2016 - B. Fischer                                 -
//-                     - split auf preg_split umgestellt                   -
//---------------------------------------------------------------------------

function Date2SearchDate($sDate)
{
    $aDatum = preg_split('/[\:\.\-\/]+/', (string) $sDate, -1, PREG_SPLIT_DELIM_CAPTURE);
    $sSearchDate = $aDatum[2].$aDatum[1].$aDatum[0];

    return $sSearchDate;
} // Date2SearchDate()


//---------------------------------------------------------------------------
//- Name        :   DeleteDoubleEmailAdr                                    -
//- Descript    :   Doppelte eMail Adressen entfernen                       -
//- Beispiel    :   $sSaubereEmailAdrs = DeleteDoubleEmailAdr($sEmailAdrs); -
//- Args        :   (string) $sEmailAdrs        - eMail Adr. String         -
//- Ret-Values  :   (array)  $sSaubereEmailAdrs - bereinigter String        -
//- created     :    3.05.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function DeleteDoubleEmailAdr($sEmailAdrs)
{
    $sSaubereEmailAdrs = "";
    $aEmailAdrs = SplitEmailAdress($sEmailAdrs);                        // String in Array packen
    $aSaubereEmailAdrs = array_unique($aEmailAdrs);

    foreach ($aSaubereEmailAdrs AS $aSaubereEmailAdrsEntry)         // alle Empfaenger
    {
        if ($aSaubereEmailAdrsEntry != "")
            $sSaubereEmailAdrs .= $aSaubereEmailAdrsEntry.";";      // verketten
    } // foreach

    return $sSaubereEmailAdrs;
} // DeleteDoubleEmailAdr()

//---------------------------------------------------------------------------
//- Name        :   DiffTime                                                -
//- Descript    :   Erzeugt aus einem Timestamp ein Array mit derAnzahl der -
//-                     Tage, Stunden, Minuten + Sekunden                   -
//- Args        :   (string) $sTimestamp    - Timestamp                     -
//- Ret-Values  :   (array)                 - Array mit sek, min, tag + std -
//- created     :   20.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function DiffTime($sTimestamp)
{
    $sTag  = floor($sTimestamp / (3600 * 24));                      // Berechnung Tage
    $sStd  = floor($sTimestamp / 3600 % 24);                        // Berechnung Stunden
    $sMin  = floor($sTimestamp / 60 % 60);                          // Berechnung Minuten
    $sSek  = floor($sTimestamp % 60);                               // Berechnung Sekunden

    return ["sek"=>$sSek, "min"=>$sMin, "std"=>$sStd, "tag"=>$sTag];  // Als Array zurueck
} // DiffTime()


//---------------------------------------------------------------------------
//- Name        :   ExistFinalInvoice                                       -
//- Descript    :   Pruefen, ob eine Final Invoice fuer diese Contract ID   -
//-                     existiert                                           -
//- Args        :   (int)    $nContractRefId        - Contract Ref ID       -
//- Ret-Values  :   (string) $sFinalInvoiceId       - Final Invoice ID      -
//- created     :   21.10.2013 - B. Fischer                                 -
//- change      :   28.07.2015 - B. Fischer                                 -
//-                     - ExistProvisionalInvoice() zu ExistFinalInvoice()  -
//-                         umgebaut.                                       -
//-                 21.05.2019 - B. Fischer                                 -
//-                     - Storno = 0 zugefuegt                              -
//-                 10.02.2020 - B. Fischer                                 -
//-                     - AND HideInvoice = 0 zugefuegt                     -
//---------------------------------------------------------------------------

function ExistFinalInvoice($nContractRefId)
{
    $sFinalInvoiceId = "";
    $sSql   = " SELECT      ID
                            , PartialBillNr
                FROM        InvoiceFinal
                WHERE       ContractRefID = ". $nContractRefId ."
                            AND Canceled IS NULL
                            AND Storno = 0
                            AND HideInvoice = 0
                ORDER BY    PartialBillNr
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db      = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);

    return $aDbData;
} // ExistFinalInvoice()


//---------------------------------------------------------------------------
//- Name        :   ExistMissionFolder                                      -
//- Descript    :   Gibt die Anzahl der Mission Folder eines Contracts aus  -
//- Args        :   (int)   $nContractRefId     - Client ID                 -
//- Ret-Values  :   (int)   $sAnzMissionFolder  - Anzahl Mission Folder     -
//- created     :   12.03.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ExistMissionFolder($nContractRefId)
{
    $sAnzMissionFolder = "";

    $sSql = "   SELECT  COUNT(ID)   AS Anz
                FROM    ContractMissionFolder
                WHERE   ContractRefID = ". $nContractRefId ."
                        AND MfActive = 1
            ;";
    //ProtocN("LIB: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sAnzMissionFolder);
    unset($db);

    return $sAnzMissionFolder;
} // ExistMissionFolder()


//---------------------------------------------------------------------------
//- Name        :   ExistPostReports                                        -
//- Descript    :   Gibt die Anzahl der Post Reports eines Contracts aus    -
//- Args        :   (int)   $nContractRefId     - Client ID                 -
//- Ret-Values  :   (int)   $sAnzMissionFolder  - Anzahl Mission Folder     -
//- created     :   24.03.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ExistPostReports($nContractRefId)
{
    $sAnzPostReports = "";

    $sSql = "   SELECT  COUNT(ID)   AS Anz
                FROM    ContractPostReports
                WHERE   ContractRefID = ". $nContractRefId ."
                        AND PrActive = 1
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sAnzPostReports);
    unset($db);

    return $sAnzPostReports;
} // ExistPostReports()


//---------------------------------------------------------------------------
//- Name        :   ExistTempAccess                                         -
//- Descript    :   Gibt die Anzahl der Temp Access eines Contracts aus     -
//- Args        :   (int)   $nContractRefId     - Client ID                 -
//- Ret-Values  :   (int)   $sAnzTempAccess     - Anzahl Tmp Access         -
//- created     :   28.01.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ExistTempAccess($nContractRefId)
{
    $sAnzTempAccess = "";

    $sSql = "   SELECT  COUNT(ID)   AS Anz
                FROM    ContractShowLogin
                WHERE   ContractRefID = ". $nContractRefId ."
    ";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sAnzTempAccess);
    unset($db);

    return $sAnzTempAccess;
} // ExistTempAccess()


//---------------------------------------------------------------------------
//- Name        :   ExistValidFlagstateReg                                  -
//- Descript    :   Gibt die Anzahl der Valid Flagstates zurueck            -
//- Args        :   (int)   $nClientId      - Client ID                     -
//- Ret-Values  :   (int)   $nAnz           - Anzahl Valid Flagstates       -
//- created     :   16.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ExistValidFlagstateReg($nClientId)
{
    $sAktDate  = date('Ymd');                                       // Aktuelles Datum

    $sSql = "   SELECT      fsr.ID
                FROM        FlagStateReg            AS fsr
                WHERE       fsr.ClientID = ". $nClientId ."
                            AND DATE_FORMAT(fsr.RegUntil, '%Y%m%d') > ". $sAktDate ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db = new db();
    $aDummy = $db->execute($sSql);

    $nAnz = $db->num_rows();                                        // Passenden Datenbankeintrag gefunden
    unset($db);

    if ($nAnz > 0)                                                  // Datenbankeintrag gefunden
        return $nAnz;
    else
        return 0;
} // ExistValidFlagstateReg()


//---------------------------------------------------------------------------
//- Name        :   ExistWeaponSN                                           -
//- Descript    :   Pruefen, ob eine Waffen Seriennummer bereits existiert  -
//- Args        :   (int)    $nSN                   - Serial No             -
//- Ret-Values  :   (bool)   true - Existiert; false - exitiert nicht       -
//- created     :   18.10.2017 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function ExistWeaponSN($nSN)
{
    $bWeaponSnExist = false;                                        // Retwert default false

    $sSql = "   SELECT      ID
                FROM        Weapons
                WHERE       SerialNo = '". $nSN ."'
                            AND (Aktiv = 1 OR (Aktiv = 0 AND Approved_SoldDestroy = 0))
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();                                         // Neues DB object
    $aWeaponSn  = $db->execute($sSql);                              // DB Query

    if ($db->num_rows() > 0)                                        // Datenbankeintrag gefunden
        $bWeaponSnExist = true;                                     // Ret Wert setzen

    unset($db);                                                     // Object zerstoeren

    return $bWeaponSnExist;                                         // Zurueck mit Ret Wert
} // ExistWeaponSN()


//---------------------------------------------------------------------------
//- Name        :   FlagStateRegNeeded                                      -
//- Descript    :   Pruefen, ob Flagstate Regulations benoetigt werden      -
//- Args        :   (int)   $nFlagId        - Flat Id                       -
//- Ret-Values  :   (bool)  $sFlagstateReg  - Flagstate benoetigt = true    -
//- created     :   16.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function FlagStateRegNeeded($nFlagId)
{
    $sFlagstateReg = 0;

    $sSql = "   SELECT      OwnFlagstateRegulations
                FROM        lov_countries
                WHERE       ID = ". $nFlagId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sFlagstateReg);
    unset($db);

    return $sFlagstateReg;
} // FlagStateRegNeeded()


//---------------------------------------------------------------------------
//- Name        :   GetAccess4                                              -
//- Descript    :   Ermitteln von Client + Vessel ID anderen Clients auf    -
//-                     die der Zugriff gestattet wurde                     -
//- Args        :   (int)    $nCompanyId        - Company ID                -
//- Ret-Values  :   (array)  $aAccess4          - Array mit Client+Vessel ID-
//- created     :   12.07.2017 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetAccess4($nCompanyId)
{
    $sSql = "   SELECT      DISTINCT
                            fk_client
                            , fk_vessel
                FROM        client_vessels
                WHERE       Access4CompanyID = ". $nCompanyId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aAccess4   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aAccess4;
} // GetAccess4()


//---------------------------------------------------------------------------
//- Name        :   GetAlertEmailCopyAdress                                 -
//- Descript    :   Alert eMail Copy Adressen aus DB lesen                  -
//- Args        :   (int)   $nCompanyId     - Company ID                    -
//-                 (int)   $nVesselId      - Vessel ID                     -
//- Ret-Values  :   (array) $aEmailData     - eMail Adresse Datenarray      -
//- created     :    3.05.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetAlertEmailCopyAdress($nCompanyId, $nVesselId)
{
    $sSql   = " SELECT      cv.eMailAlertCopy
                            , cv.Access4CompanyID
                FROM        client_vessels      AS  cv
                WHERE       cv.fk_vessel = ". $nVesselId ."
                            AND fk_client = ". $nCompanyId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();                                         // Neues DB Object
    $aEmailData = $db->GetDBAssoc($sSql);                           // Query
    unset($db);                                                     // DB Object zerstoeren

    return $aEmailData;
} // GetAlertEmailCopyAdress()


//---------------------------------------------------------------------------
//- Name        :   GetAllPricingsByContractRefId                           -
//- Descript    :   Alle Preise der Proposals eines Contracts auslesen      -
//- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
//- Ret-Values  :   (array)  $aPricingSum       - Pricing Details           -
//- created     :   22.06.2015 - Bernd Fischer                              -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetAllPricingsByContractRefId($nContractRefId)
{
    $sSql    = "SELECT      c.ContractID
                            , cp.ID
                            , cp.GrandTotal
                            FROM        ContractPricing AS  cp
                            LEFT JOIN   Contracts       AS  c   ON  c.ID    = cp.ContractRefID
                            WHERE       ContractRefID = ". $nContractRefId ."
                            ORDER BY    cp.ID
                ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aPricingSum    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPricingSum;
} // GetAllPricingsByContractRefId()


//---------------------------------------------------------------------------
//- Name        :   GetAnzahlFalseLogins                                    -
//- Descript    :   Anzahl der Fehlerhaften Logins aus DB abfragen          -
//- Args        :   (void) keine                                            -
//- Ret-Values  :   (void) keine                                            -
//- created     :   17.07.2009 - Bernd Fischer                              -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetAnzahlFalseLogins()
{
    $sSql    = "SELECT count(id) AS computed FROM user_logins WHERE logindatetime > DATE_ADD(CURRENT_TIMESTAMP, INTERVAL -1 HOUR) AND status='False';";
    $db      = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);

    return ($aDbData[1]['computed']);
} // GetAnzahlFalseLogins()


//---------------------------------------------------------------------------
//- Name        :   GetAnzPricingDetails                                    -
//- Descript    :   Ermittelt die Anzahl Pricing Details fuer diesen Contract-
//- Args        :   (int)  $nCDBID      - Contract Ref ID                   -
//- Ret-Values  :   (int)  Anzahl gefundene Datensaetze                     -
//- created     :    5.06.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetAnzPricingDetails($nCDBID)
{
    $aPricings = [];

    $sSql       = " SELECT ID, ContractRefID FROM ContractPricing WHERE ContractRefID = ". $nCDBID ." ORDER BY ID;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aPricings  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPricings;
} // GetAnzPricingDetails()


//---------------------------------------------------------------------------
//- Name        :   GetBestPrice                                            -
//- Descript    :   Niedrigsten Price aller Contracts mit Same Contract ID  -
//-                     ermitteln                                           -
//- Args        :   (int)    $nSCNo         - Same Contract No              -
//-                 (int)    $nContrRefId   - Contract Ref ID               -
//- Ret-Values  :   (string) $sBestPrice    - Niedrigster Price             -
//- created     :   22.06.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetBestPrice($nSCNo, $nContrRefId)
{
    $sBestPrice = "";

    $sAddWhere = $nSCNo == 0 ? "ID = ". $nContrRefId ."" : "SCNo = ". $nSCNo ."";

    $sSql = "   SELECT  MIN(GrandTotal)
                FROM    ContractPricing
                WHERE   ContractRefID IN (SELECT ID FROM Contracts WHERE ". $sAddWhere .")
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sBestPrice);
    unset($db);

    return $sBestPrice;
} // GetBestPrice()


//---------------------------------------------------------------------------
//- Name        :   GetBerechtigungsID                                      -
//- Descript    :   Aufgrund der Menue ID die BerechtigungsID ermitteln     -
//- Args        :   (array) $aBerechtigung  - array mit Berechtigungen      -
//-                 (int)   $nMenuID        - Menue ID                      -
//- Ret-Values  :   (int)   Berechtigungs ID                                -
//- created     :    5.08.2010 - B. Fischer                                 -
//- change      :   18.07.2013 - B. Fischer                                 -
//-                     - $_SESSION['TmpShow'] eingebunden                  -
//---------------------------------------------------------------------------

function GetBerechtigungsID($aBerechtigung, $nMenuID)
{
    if ($nMenuID == "")
        return -1;

    if (isset($_SESSION['TmpShow']) && $_SESSION['TmpShow'] == 1)
        return 0;

    foreach ($aBerechtigung AS $nBerKey => $aAuth)
    {
        foreach ($aAuth AS $sKey => $sValue)
        {
            if (($sKey == "MenuID") &&
                ($nMenuID == $sValue) &&
                ($aAuth['Activ'] == 1))
            {
                return $nBerKey;
            }
        }
    }

    return -1;
} // GetBerechtigungsID()


//---------------------------------------------------------------------------
//- Name        :   GetCharterer                                            -
//- Descript    :   Charterer Daten aus DB lesen                            -
//- Args        :   (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nAktivFilter  - Filter                        -
//- Ret-Values  :   (array)  $aCharterer    - Charterer Daten               -
//- created     :   12.11.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetCharterer($nReederID, $nAktivFilter = 0)
{
    $sAddWhere = null;
    switch ($nAktivFilter)
    {
        case 0:                                                         // all
            break;

        case 1:                                                         // active
            $sAddWhere = 'AND Aktiv = 1';
            break;

        case 2:                                                         // non active
            $sAddWhere = 'AND Aktiv = 0';
            break;
    } // switch

    $sSql = "   SELECT      *
                FROM        Charterer
                WHERE       ClientID = ". $nReederID ."
                ". $sAddWhere ."
            ;";
    //ProtocN("Charterer: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();
    $aCharterer = $db->GetDBAssoc($sSql);
    unset($db);

    return $aCharterer;
} // GetCharterer()

//---------------------------------------------------------------------------
//- Name        :   GetChartererById                                        -
//- Descript    :   Charterer Daten aus DB lesen                            -
//- Args        :   (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nAktivFilter  - Filter                        -
//- Ret-Values  :   (array)  $aCharterer    - Charterer Daten               -
//- created     :   12.11.2015 - B. Fischer                                 -
//- change      :   24.11.2017 - B. Fischer                                 -
//-                     - $nGuardconBox3Typ + $nGuardconBox3ID zugefuegt    -
//-                  9.07.2018 - B. Fischer                                 -
//-                     - Box3NameLine1a zugefuegt                          -
//---------------------------------------------------------------------------

function GetChartererById($nChartererID, $nGuardconBox3Typ, $nGuardconBox3ID)
{
    $sSql = match ($nGuardconBox3Typ) {
        2 => "   SELECT      Box3NameLine1           AS ChartererName
                                    , Box3NameLine1a        AS ChartererName2
                                    , Box3NameLine2         AS Town
                                    , Box3OfficeLine1       AS ZipCode
                                    , Box3OfficeLine2       AS Street
                                    , Box3OfficeLine3       AS Country

                        FROM        ContractAltGuardconB3
                        WHERE       ID = ". $nGuardconBox3ID ."
                    ;",
        default => "   SELECT      *
                        FROM        Charterer
                        WHERE       ID = ". $nChartererID ."
                    ;",
    }; // switch

    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();
    $aCharterer = $db->GetDBAssoc($sSql);
    unset($db);

    return $aCharterer;
} // GetChartererById()


//---------------------------------------------------------------------------
//- Name        :   GetCompanyIdByContractId                                -
//- Descript    :   Company (SM) anhand der Contract ID aus DB lesen        -
//- Args        :   (int)  $nContractRefId  - Contract ID                   -
//- Ret-Values  :   (int)  $nCompanyId      - Company ID                    -
//- created     :   16.05.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetCompanyIdByContractId($nContractRefId)
{
    $nCompanyId = "";
    $sSql = "   SELECT      CompanyID
                FROM        Contracts
                WHERE       ID = ". $nContractRefId ."
            ;";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nCompanyId);
    unset($db);

    return $nCompanyId;
} // GetCompanyIdByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetCompanyNameById                                      -
//- Descript    :   Ermitteln des Company Name anhand der User ID           -
//- Args        :   (int)  $nUId        - User ID                           -
//- Ret-Values  :   (int)  $nCompanyID  - Company ID                        -
//- created     :   19.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetCompanyNameById($nCompanyId)
{
    $sCompanyName = "";
    $sSql   = " SELECT lc.name FROM lov_clients AS lc WHERE lc.ID=". $nCompanyId .";";
    //ProtocN("LIB - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sCompanyName);
    unset($db);

    return $sCompanyName;
} // GetCompanyNameById()


//---------------------------------------------------------------------------
//- Name        :   GetCompanyIdByUserId                                    -
//- Descript    :   Ermitteln der Company ID anhand der User ID             -
//- Args        :   (int)  $nUId        - User ID                           -
//- Ret-Values  :   (int)  $nCompanyID  - Company ID                        -
//- created     :   10.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetCompanyIdByUserId($nUId)
{
    $nCompanyID = 0;
    $sSql   = " SELECT fk_company FROM lov_user WHERE User_ID=". $nUId .";";
    //ProtocN("LIB - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nCompanyID);
    unset($db);

    return $nCompanyID;
} // GetCompanyIdByUserId()


//---------------------------------------------------------------------------
//- Name        :   GetConcludeWithPricingId                                -
//- Descript    :   Ermitteln die Pricing ID mit der ein Contract concluded -
//-                     wurde                                               -
//- Args        :   (int)  $nContractRefId      - Contract ID               -
//- Ret-Values  :   (int)  $nPricingID          - Pricing ID                -
//- created     :    5.08.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetConcludeWithPricingId($nContractRefId)
{
    $nPricingID = 0;

    $sSql   = " SELECT  ConcludeWithPricingID
                FROM    Contracts
                WHERE   ID = ". $nContractRefId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nPricingID);
    unset($db);

    return $nPricingID;
} // GetConcludeWithPricingId()


//---------------------------------------------------------------------------
//- Name        :   GetConfig                                               -
//- Descript    :   Konfigurationsdaten fuer das Programm aus DB lesen      -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   (array) $aConf  - Array mit Konfig Daten                -
//- created     :    4.02.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetConfig()
{
    $aConf = [];
    $sSql  = " SELECT * FROM config WHERE ConfID='1'; ";
    //ProtocN("LIB - sSql", $sSql, false, __FUNCTION__, __LINE__);

    $db = new db();
    $aRetValue = $db->execute($sSql);
    unset($db);

    foreach ($aRetValue[1] AS $nKey => $sVar)
    {
        $aConf[$nKey] = $sVar;
    } // foreach

    return $aConf;
} // GetConfig()


//---------------------------------------------------------------------------
//- Name        :   GetContractDataById                                     -
//- Descript    :   Contract Daten anhand der ID aus DB lesen               -
//- Args        :   (int) $nContractRefId   - Contract Ref ID               -
//- Ret-Values  :   (array) $aContractData  - Contract Daten Array          -
//- created     :   14.03.2014 - B. Fischer                                 -
//- change      :   20.11.2014 - B. Fischer                                 -
//-                     - Join lov_vessels, lov_countries, lov_clients und  -
//-                         client_vessels zugefuegt                        -
//---------------------------------------------------------------------------

function GetContractDataById($nContractRefId)
{
    $sSql = "   SELECT      c.*
                            , lc.country                                        AS  FlagCountry
                            , DATE_FORMAT(c.ConcludedByPmsc, '%d.%m.%Y')        AS  ConcludedByPmsc
                            , lcl.Name                                          AS  SoName
                            , lcl2.Name                                         AS  PmscName
                            , cv.Company                                        AS  ShipCompany
                            , cbd.BoardingPoint                                 AS  BoardingPoint
                            , cbd.DropOffPoint                                  AS  DropOffPoint
                FROM        Contracts                                           AS  c
                LEFT JOIN   lov_vessels                                         AS  lv      ON  lv.IMO              =   c.IMO
                LEFT JOIN   lov_countries                                       AS  lc      ON  lc.ID               =   lv.fk_flag
                LEFT JOIN   lov_clients                                         AS  lcl     ON  lcl.ID              =   c.CompanyID
                LEFT JOIN   lov_clients                                         AS  lcl2    ON  lcl2.ID             =   c.fk_pmsc
                LEFT JOIN   client_vessels                                      AS  cv      ON  cv.fk_vessel        =   lv.ID
                LEFT JOIN   ContractBoardingDropoff                             AS  cbd     ON  cbd.ContractRefID   =   c.ID
                WHERE       c.ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

    $db             = new db();
    $aContractData  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractData;
} // GetContractDataById()


//---------------------------------------------------------------------------
//- Name        :   GetContractedPricingIdByContractDbId                    -
//- Descript    :   Pricing ID aus Contractdaten lesen mit der ein Contract -
//-                     concluded wurde                                     -
//- Args        :   (int)   $nContractRefId     - Contract Referenz ID      -
//- Ret-Values  :   (string $sPricingId         - Pricing ID String         -
//- created     :   17.08.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractedPricingIdByContractDbId($nContractRefId)
{
    $sPricingId = "";

    $sSql = "SELECT ConcludeWithPricingID FROM Contracts WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sPricingId);
    unset($db);

    return $sPricingId;
} // GetContractedPricingIdByContractDbId()


//---------------------------------------------------------------------------
//- Name        :   GetContractIdByContractDbId                             -
//- Descript    :   Contract ID (Lange Version) anhand der Contract DB ID   -
//-                     aus DB lesen                                        -
//- Args        :   (int)   $nContractRefId     - Contract Referenz ID      -
//- Ret-Values  :   (string $sContractId        - Contract ID String        -
//- created     :   21.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractIdByContractDbId($nContractRefId)
{
    $sContractId = "";

    $sSql = "SELECT ContractID FROM Contracts WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sContractId);
    unset($db);

    return $sContractId;
} // GetContractIdByContractDbId()


//---------------------------------------------------------------------------
//- Name        :   GetContractIdsBySCNo                                    -
//- Descript    :   Alle einzelnen Contract IDs der Same Contract einlesen  -
//- Args        :   (int)    $nSameContractNo   - Same Contract No          -
//- Ret-Values  :   (array)  $aContracts        - Array mit Contract IDs    -
//- created     :    6.11.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractIdsBySCNo($nSameContractNo)
{
    $sSql = "   SELECT  ID
                FROM    Contracts
                WHERE   SCNo = ". $nSameContractNo ."
            ;";
    //ProtocN("GenRemark2Contract: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();                                         // Neues DB Object
    $aContracts = $db->GetDBAssoc($sSql);                           // Assoc Array aus DB lesen
    unset($db);                                                     // DB Object zerstoeren

    return $aContracts;                                             // Zurueck mit Datenarray
} // GetContractIdsBySCNo()


//---------------------------------------------------------------------------
//- Name        :   GetContractLastAction                                   -
//- Descript    :   Last Actions zum Contract aus DB lesen                  -
//- Args        :   (string)    $sRoleID        - Role ID                   -
//-                 (int)       $nContrRefId    - Contract Ref ID           -
//- Ret-Values  :   (array)     $aLastAction    - Last Action Data aus DB   -
//- created     :   10.07.2012 - B. Fischer                                 -
//- change      :    4.11.2013 - B. Fischer                                 -
//-                     - SeenTime + ActionTime zugefuegt                   -
//---------------------------------------------------------------------------

function GetContractLastAction($sRoleId, $nContrRefId)
{
    switch ($sRoleId)
    {
        case CLIENT_REEDER:                                         // Reeder
        case CLIENT_BROKER:                                         // Broker

            $sSeenDate  = "DATE_FORMAT(SeenSoDate, '%d.%m.%Y')  AS  SeenDate";
            $sSeenTime  = "DATE_FORMAT(SeenSoDate, '%H:%i:%s')  AS  SeenTime";
            $sSeenBy    = "c.SeenSoUserID";
            break;

        case CLIENT_PMSC:                                           // Pmsc
            $sSeenDate  = "DATE_FORMAT(SeenPmscDate, '%d.%m.%Y')  AS SeenDate";
            $sSeenTime  = "DATE_FORMAT(SeenPmscDate, '%H:%i:%s')  AS SeenTime";
            $sSeenBy    = "c.SeenPmscUserID";
            break;

        default:                                                    // MRQ
            $sSeenDate  = "DATE_FORMAT(SeenMrqDate, '%d.%m.%Y')  AS SeenDate";
            $sSeenTime  = "DATE_FORMAT(SeenMrqDate, '%H:%i:%s')  AS SeenTime";
            $sSeenBy    = "c.SeenMrqUserID";
            break;
    } // switch

    $sSql = "   SELECT      c.ID                                    AS  ID
                            , c.ContractRefID                       AS  ContractRefID
                            , c.ActionText                          AS  ActionText
                            , c.DoneByUserID                        AS  DoneByUserID
                            , DATE_FORMAT(ActionDate, '%d.%m.%Y')   AS  ActionDate
                            , DATE_FORMAT(ActionDate, '%H:%i:%s')   AS  ActionTime
                            , ". $sSeenDate ."
                            , ". $sSeenTime ."
                            , lu.UserName                           AS  DoneByUser
                            , lu2.UserName                          AS  SeenByUser
                FROM        ContractLastAction                      AS  c
                LEFT JOIN   lov_user                                AS  lu  ON  lu.User_ID = c.DoneByUserID
                LEFT JOIN   lov_user                                AS  lu2 ON  lu2.User_ID = ". $sSeenBy ."
                WHERE       ContractRefID = ". $nContrRefId ."
                ORDER BY    ID DESC
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aLastAction    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aLastAction;
} // GetContractLastAction()


//---------------------------------------------------------------------------
//- Name        :   GetContractLastActionSeenStatus                         -
//- Descript    :   Last Actions Status eines Contract aus DB lesen         -
//- Args        :   (string)    $sRoleId        - Role ID                   -
//-                 (int)       $nContrRefId    - Contract Ref ID           -
//- Ret-Values  :   (int)       $nAnzUnseen     - Anzahl Unseen Actions     -
//- created     :   10.07.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractLastActionSeenStatus($sRoleId, $nContrRefId)
{
    $nAnzUnseen = 0;

    $sSelect = match ($sRoleId) {
        CLIENT_REEDER, CLIENT_BROKER => "SeenSO",
        CLIENT_PMSC => "SeenPmsc",
        default => "SeenMrq",
    }; // switch

    $sSql = "   SELECT      COUNT(". $sSelect .")
                FROM        ContractLastAction      AS  c
                WHERE       ContractRefID = ". $nContrRefId ."
                            AND ". $sSelect ." = 0
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nAnzUnseen);
    unset($db);

    return $nAnzUnseen;
} // GetContractLastActionSeenStatus()


//---------------------------------------------------------------------------
//- Name        :   GetContractRefIdByContractId                            -
//- Descript    :   Contract Ref ID Anhand der Contract ID aus DB lesen     -
//- Args        :   (string)    $sContractId    - Contract ID               -
//- Ret-Values  :   (int)       $nContractRefId - Contract Ref ID           -
//- created     :   20.09.2016 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractRefIdByContractId($sContractId)
{
    $nContractRefId= 0;

    $sSql = "   SELECT ID
                FROM Contracts
                WHERE ContractID = '". $sContractId ."'
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nContractRefId);
    unset($db);

    return $nContractRefId;
} // GetContractRefIdByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetContractSpecTermsOpenStatus                          -
//- Descript    :   Anzahl offene Contract Specific Terms ermitteln         -
//- Args        :   (string)    $sRoleId        - Role ID                   -
//-                 (int)       $nContrRefId    - Contract Ref ID           -
//- Ret-Values  :   (int)       $nAnzOpenTerms  - Anzahl offene Terms       -
//- created     :   11.07.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractSpecTermsOpenStatus($sRoleId, $nContrRefId)
{
    $nAnzOpenTerms = 0;

    $sSql = "   SELECT      COUNT(ID)
                FROM        ContractTerms
                WHERE       ContractRefID = ". $nContrRefId ."
                            AND ((SoBr_Proposed IS NOT NULL OR Pmsc_Proposed IS NOT NULL)
                                    AND (SoBr_Withdrawn IS NULL AND Pmsc_Withdrawn IS NULL)
                                    AND (SoBr_Accepted  IS NULL AND Pmsc_Accepted  IS NULL)
                                    AND (SoBr_Declined  IS NULL AND Pmsc_Declined  IS NULL)
                                )
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nAnzOpenTerms);
    unset($db);

    return $nAnzOpenTerms;
} // GetContractSpecTermsOpenStatus()


//---------------------------------------------------------------------------
//- Name        :   GetContractStatus                                       -
//- Descript    :   Gibt den Status des Contracts zurueck                   -
//- Args        :   (int)    $nContrRefId   - Contract DB ID                -
//- Ret-Values  :   (string) $sStatusText   - Contract Status Text          -
//- created     :   29.04.2013 - B. Fischer                                 -
//- change      :   10.07.2013 - B. Fischer                                 -
//-                     - Statustext fuer Declined + Conclude auf So + PMSC -
//-                         separiert                                       -
//-                 29.10.2013 - B. Fischer                                 -
//-                     - Statusabfrage + Status "Canceled" zugefuegt       -
//---------------------------------------------------------------------------

function GetContractStatus($nContrRefId)
{
    $sStatusText = null;
    $nDefIdx = 1;                                                   // Default Index

    $sSql = "   SELECT      ID
                            , Proposed
                            , Completed
                            , ConcludedByPmsc
                            , ConcludedBySo
                            , DeclinedByPmsc
                            , DeclinedBySo
                            , Withdrawn
                            , Canceled
                FROM        Contracts
                WHERE       ID =  ". $nContrRefId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db             = new db();
    $aContrStatus   = $db->GetDBAssoc($sSql);
    unset($db);

    if ($aContrStatus[$nDefIdx]['Canceled'] != "")
        $sStatusText = "canceled";
    elseif ($aContrStatus[$nDefIdx]['Withdrawn'] != "")
        $sStatusText = "withdrawn";
    elseif ($aContrStatus[$nDefIdx]['Completed'] != "")
        $sStatusText = "completed";
    elseif (($aContrStatus[$nDefIdx]['DeclinedByPmsc'] != "") && ($aContrStatus[$nDefIdx]['DeclinedBySo'] != ""))
        $sStatusText = "declined";
    elseif (($aContrStatus[$nDefIdx]['DeclinedByPmsc'] == "") && ($aContrStatus[$nDefIdx]['DeclinedBySo'] != ""))
        $sStatusText = "declined by Ship Manager";
    elseif (($aContrStatus[$nDefIdx]['DeclinedByPmsc'] != "") && ($aContrStatus[$nDefIdx]['DeclinedBySo'] == ""))
        $sStatusText = "declined by PMSC";
    elseif (($aContrStatus[$nDefIdx]['ConcludedByPmsc'] != "") && ($aContrStatus[$nDefIdx]['ConcludedBySo'] != ""))
        $sStatusText = "concluded";
    elseif (($aContrStatus[$nDefIdx]['ConcludedByPmsc'] == "") && ($aContrStatus[$nDefIdx]['ConcludedBySo'] != ""))
        $sStatusText = "concluded by Ship Manager";
    elseif (($aContrStatus[$nDefIdx]['ConcludedByPmsc'] != "") && ($aContrStatus[$nDefIdx]['ConcludedBySo'] == ""))
        $sStatusText = "concluded by PMSC";
    elseif ($aContrStatus[$nDefIdx]['Proposed'] != "")
        $sStatusText = "proposed";

    return $sStatusText;
} // GetContractStatus()


//---------------------------------------------------------------------------
//- Name        :   GetContractTerms                                        -
//- Descript    :   Contract Terms aus DB lesen                             -
//- Args        :   (int) $nContractId      - Contract ID                   -
//- Ret-Values  :   keine (void)                                            -
//- created     :    9.01.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractTerms($nContractId)
{
    $sSql = "   SELECT  *
                        , DATE_FORMAT(SoBr_Proposed, '%d.%m.%Y')    AS  SoBr_Proposed
                        , DATE_FORMAT(Pmsc_Proposed, '%d.%m.%Y')    AS  Pmsc_Proposed
                        , DATE_FORMAT(SoBr_Withdrawn, '%d.%m.%Y')   AS  SoBr_Withdrawn
                        , DATE_FORMAT(Pmsc_Withdrawn, '%d.%m.%Y')   AS  Pmsc_Withdrawn
                        , DATE_FORMAT(SoBr_Accepted, '%d.%m.%Y')    AS  SoBr_Accepted
                        , DATE_FORMAT(Pmsc_Accepted, '%d.%m.%Y')    AS  Pmsc_Accepted
                        , DATE_FORMAT(SoBr_Declined, '%d.%m.%Y')    AS  SoBr_Declined
                        , DATE_FORMAT(Pmsc_Declined, '%d.%m.%Y')    AS  Pmsc_Declined
                FROM    ContractTerms
                WHERE   ContractRefID = ". $nContractId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db             = new db();
    $aContractTerms = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractTerms;
} // GetContractTerms()


//---------------------------------------------------------------------------
//-  Name       :   GetContractTmpShowDatenByContractId                     -
//-  Descript   :   ContractDaten fuer Temp Session anhand der ID einlesen  -
//-  Args       :   (string) $sContractId       - Contract ID               -
//-  Ret-Value  :   (array)  $aTmpContractData  - Contract Daten            -
//-  created    :   18.07.2013 - B. Fischer                                 -
//-  change     :                                                           -
//---------------------------------------------------------------------------

function GetContractTmpShowDatenByContractId($sContractId)
{
    $sSql               = " SELECT * FROM Contracts WHERE ContractID = '". $sContractId ."'";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db                 = new db();
    $aTmpContractData   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aTmpContractData;
} // GetContractTmpShowDatenByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetContractViaPorts                                     -
//- Descript    :   Alle Contract Via Ports eines Contractes aus DB lesen   -
//- Args        :   (int)    $nCoId                 - Contract DB ID        -
//- Ret-Values  :   (array)  $aContractViaPorts     - Datenbank Array       -
//- created     :   23.04.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractViaPorts($nCoId)
{
    $sSql = "   SELECT      *
                            , DATE_FORMAT(Eta, '%d.%m.%Y')  AS  ViaEta
                            , DATE_FORMAT(Etd, '%d.%m.%Y')  AS  ViaEtd
                FROM        ContractViaPorts
                WHERE       ContractRefId = '". $nCoId ."'
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db                 = new db();
    $aContractViaPorts  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractViaPorts;
} // GetContractViaPorts()


//---------------------------------------------------------------------------
//- Name        :   GetDateCreateContract                                   -
//- Descript    :   Ermitteln des Create Date der Contract ID               -
//- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
//- Ret-Values  :   (string) $sDateCreate       - Datum (dd.mm.YYYY)        -
//- created     :   27.04.2017 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetDateCreateContract($nContractRefId)
{
    if ($nContractRefId == 0)
        return "";

    $sDateCreate = "";
    $sSql = "   SELECT  DATE_FORMAT(DateCreate, '%d.%m.%Y')
                FROM Contracts
                WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sDateCreate);
    unset($db);

    return $sDateCreate;
} // GetDateCreateContract()


//---------------------------------------------------------------------------
//- Name        :   GetDepotPmscId                                          -
//- Descript    :   Depot Pmsc ID aus DB lesen                              -
//- Args        :   (int)    $nPmscId       - Pmsc ID                       -
//- Ret-Values  :   (array)  $aDepot        - Array mit Depot Daten         -
//- created     :   18.01.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetDepotPmscId($nPmscId)
{
    $sSqlDepot = "  SELECT      pd.LendPmscID
                    FROM        MRQ.PmscDeposit         AS  pd
                    WHERE       pd.StammPmscID = ". $nPmscId ."
                ;";
    //ProtocN("LIB: sSqlDepot", $sSqlDepot, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();                                             // Neues DB Object
    $aDepot = $db->GetDBAssoc($sSqlDepot);                          // Query
    unset($db);                                                     // DB Object zerstoeren
    return $aDepot;
} // GetDepotPmscId()


//---------------------------------------------------------------------------
//- Name        :   GetEmailDataById                                        -
//- Descript    :   eMail Daten (Text / Subject) anhand der ID aus DB lesen -
//- Args        :   (int)    $nMailId       - eMail ID                      -
//- Ret-Values  :   (array)  $aMailData     - Array mit eMail Daten         -
//- created     :    6.07.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetEmailDataById($nMailId)
{
    $sSql = "   SELECT      e.*
                FROM        EmAlert             AS  e
                WHERE       ID = ". $nMailId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aMailData  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aMailData;
} // GetEmailDataById()


//---------------------------------------------------------------------------
//-  Name       :   GetExtension                                            -
//-  Descript   :   Ermittelt das File Extension eines Filenamens           -
//-  Args       :   (string)  $sFileName    - Dateiname (original)          -
//-  Ret-Value  :   (string)  $sFext        - Fileextension                 -
//-  created    :   18.06.2013 - B. Fischer                                 -
//-  change     :                                                           -
//---------------------------------------------------------------------------

function GetExtension($sFileName)
{
    $sFext = "";

    if (($nPos = strrpos((string) $sFileName, '.')) != false)
    {
        $sFname = substr((string) $sFileName, 0, $nPos);
        $sFext  = substr((string) $sFileName, - (strlen((string) $sFileName) - ($nPos + 1)));
    }

    return $sFext;
} // GetExtension()


//---------------------------------------------------------------------------
//- Name        :   GetExtensionSymbol                                      -
//- Descript    :   Extension Symbol (Grafik) zur uploaded Datei ermitteln  -
//- Args        :   (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sPath         - Pfad                          -
//-                 (string) $sFilename     - Dateiname                     -
//-                 (int)    $nHight        - Hoehe                         -
//-                 (int)    $nWidth        - Breite                        -
//-                 (int)    $nClientId     - Client ID                     -
//-                 (bool)   $nFileOk       - true (mit JS) / false (ohne JS)-
//-                 (string) $sUserInfo     - Info fuer MouseOver           -
//- Ret-Values  :   (string) $sSymbol       - Image mit Link                -
//- created     :   22.10.2013 - B. Fischer                                 -
//- change      :    4.02.2014 - B. Fischer                                 -
//-                     - nMenuID zugefuegt                                 -
//-                  3.05.2020 - B. Fischer                                 -
//-                     - $nFileOk zugefuegt                                -
//-                     - $sUserInfo zugefuegt                              -
//---------------------------------------------------------------------------

function GetExtensionSymbol($nMenuID, $sPath, $sFilename, $nHight = 35, $nWidth = 35, $nClientId = 0, $bFileOk = true, $sUserInfo = "")
{
    $sFile          = $sPath.$sFilename;
    $sPathParts     = pathinfo($sFile);
    $sAlt           = $bFileOk == true ? $sFilename : "Not Approved";
    $sJsMouseOver   = $sUserInfo != "" ? "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sUserInfo)) ."');\" onmouseout='UnTip();'" : "";

    switch (strtoupper($sPathParts['extension']))
    {
        case "JPG":
        case "JPEG":
        case "GIF":
        case "BMP":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '1', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/jpeg_extension.jpeg' width='". ($nWidth + 10) ."'  height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        case "ZIP":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/zip_extension.jpeg' width='". ($nWidth + 10) ."'  height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        case "WMA":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/audio_extension.jpeg' width='". ($nWidth + 10) ."'  height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        case "TXT":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/txt_extension.jpeg' width='". ($nWidth + 10) ."' height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        case "PDF":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/pdf_extension.jpeg' width='". ($nWidth + 10) ."'  height='". ($nHight + 10) ."' border='0' ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        case "DOC":
        case "DOCX":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/word_extension.jpeg' width='". ($nWidth + 10) ."' height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        case "XLS":
        case "XLSX":
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/excel_extension.jpeg' width='". ($nWidth + 10) ."' height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;

        default:
            $sJsShow = $bFileOk == true ? "\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sFilename ."', '0', '". $nClientId ."');\"" : "";
            $sSymbol = "<img alt='". $sAlt ."' src='images/Fragezeichen.jpeg' width='". ($nWidth + 10) ."' height='". ($nHight + 10) ."' border='0'  ". $sJsMouseOver ." onclick=". $sJsShow .">";
            break;
    } // switch

    return $sSymbol;
} // GetExtensionSymbol()


//---------------------------------------------------------------------------
//- Name        :   GetFileNameIntro                                        -
//- Descript    :   Ermitteln der Filenamen Vorzeichen fuer die Buttonbe-   -
//-                     zeichnung                                           -
//- Info        :   INV = SO Invoice, PA = PMSC Invoice, MRQ = MRQ Invoice  -
//- Args        :   (string) $sFileName     - Filename                      -
//- Ret-Values  :   (string) $sFileIntro    - Filenamen vorzeichen          -
//- created     :   11.08.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetFileNameIntro($sFileName)
{
    $sFileIntro = null;
    if (($nPos = stripos((string) $sFileName, '_')) != false)
    {
        $sFileIntro = substr((string) $sFileName, 0, $nPos);
    }

    return $sFileIntro;
} // GetFileNameIntro


//---------------------------------------------------------------------------
//- Name        :   GetFilesFromDir                                         -
//- Descript    :   Dateien aus einem Direktory einlesen.                   -
//- Args        :   (string) $sPath         - Verzeichnis Name              -
//- Ret-Values  :   (array)  $aFileList     - Array mit Dateien             -
//- created     :    2.11.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetFilesFromDir($sPath)
{
    $aFilePart  = [];
    $aFileList  = [];
    $dir        = new DirectoryIterator($sPath);
    $i          = 0;

    foreach ($dir AS $fileinfo)
    {
        $aFilePart = preg_split('#_#m', $fileinfo->getFilename(), 4);

        if ($aFilePart[0][0] != ".")                // .Dir uebergehen
        {
            $aFileList[$i]['FileName'] = $fileinfo->getFilename();
            $aFileList[$i]['FileDate'] = date('d.m.Y H:i', $fileinfo->getMTime());
            $i++;
        }
    } // foreach

    return $aFileList;
} // GetFilesFromDir()


//---------------------------------------------------------------------------
//- Name        :   GetFinalInvoiceIdByContractRefId                        -
//- Descript    :   Final Invoice Id aus DB lesen                           -
//- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
//- Ret-Values  :   (int)   $nFinalInvoiceId    - Final Invoice DB ID       -
//- created     :   21.10.2014 - B. Fischer                                 -
//- change      :   17.07.2018 - B. Fischer                                 -
//-                     - Storno in Abfrage eingebunden                     -
//---------------------------------------------------------------------------

function GetFinalInvoiceIdByContractRefId($nContractRefId)
{
    $nFinalInvoiceId = "";

    $sSql = "   SELECT  ID
                FROM    InvoiceFinal
                WHERE   ContractRefID = ". $nContractRefId ."
                        AND Storno = 0
            ;";
    //ProtocN("LIB: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $nFinalInvoiceId);
    unset($db);

    $nFinalInvoiceId = $nFinalInvoiceId == "" ? 0 : $nFinalInvoiceId;

    return $nFinalInvoiceId;
} // GetFinalInvoiceIdByContractRefId()


//---------------------------------------------------------------------------
//- Name        :   GetFlagByID                                             -
//- Descript    :   Flagge Anhand der FlaggenID (CountryID) aus DB lesen    -
//- Args        :   (int)    $nFlagId       - Flaggen (Country) ID          -
//- Ret-Values  :   (string) $sFlagFileName - Flagge (Dateiname)            -
//- created     :   24.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetFlagByID($nFlagId)
{
    $sFlagFileName = "";

    $sSql = "   SELECT  c.flag
                FROM    lov_countries   AS c
                WHERE   c.ID = ". $nFlagId ."
            ;";
    //ProtocN("LIB: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sFlagFileName);
    unset($db);

    return $sFlagFileName;
} // GetFlagByID()


//---------------------------------------------------------------------------
//- Name        :   GetFlagQualificationById                                -
//- Descript    :   Flag Qualification fuer PCASP Anhand der ID aus DB lesen-
//- Args        :   (int)    $nQualiTyp     - Qualification Typ ID          -
//-                 (string) $sCountryID    - Country ID                    -
//- Ret-Values  :   (array) $aFlagQuali     - array mit Default Qualif.     -
//- created     :   29.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetFlagQualificationById($nQualiTyp)
{
    $sSql = "   SELECT      pmq.ID              AS ID
                            , pmq.Bezeichnung   AS QualiBezeichnung
                FROM        PcaspMdQuali        AS  pmq
                WHERE       TypID = ". $nQualiTyp ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aDefQuali  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aDefQuali;
} // GetFlagQualificationById()


//---------------------------------------------------------------------------
//- Name        :   GetFlagstateReq                                         -
//- Descript    :   Flagstate requirements aus DB lesen                     -
//- Args        :   (int)    $nCountryId    - Optional Country ID           -
//- Ret-Values  :   (array) $aFlagReq       - array mit Flag req            -
//- created     :   29.09.2014 - B. Fischer                                 -
//- change      :    1.10.2014 - B. Fischer                                 -
//-                     - Parameter Country ID zugefuegt                    -
//---------------------------------------------------------------------------

function GetFlagstateReq($nCountryId = 0)
{
    $sAddWhere = $nCountryId == -1 ? " CountryID = 0 " : " CountryID > 0 ";

    $sSql = "   SELECT      pmt.*
                            , lc.flag
                FROM        PcaspMdTypen        AS  pmt
                LEFT JOIN   lov_countries       AS  lc  ON  lc.ID = pmt.CountryID
                WHERE       ". $sAddWhere ."
                            AND pmt.Aktiv = 1
                ORDER BY    TypBezeichnung
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aFlagReq   = $db->GetDBAssoc($sSql);
    unset($db);

    return  $aFlagReq;
} // GetFlagstateReq()


//---------------------------------------------------------------------------
//- Name        :   GetGuardconAdrBox3                                      -
//- Descript    :   GetGuardconAdrBox3 fuer Contract aus DB lesen           -
//- Args        :   (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nTyp          - Box Typ (Adresse)             -
//-                 (int)    $nAktivFilter  - Filter                        -
//- Ret-Values  :   (array)  $aCharterer    - Charterer Daten               -
//- created     :   23.11.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetGuardconAdrBox3($nReederID, &$nTyp = "", $nAktivFilter = 0, $nGuardconBox3ID)
{
    global $aAltGuardconBox3;                                       // Globales Array einbinden
    $sAktiv     = "";                                               // Buffer fuer Aktiv
    $sDelete    = "";                                               // Buffer fuer Delete

    $db         = new db();                                         // Neues DB Object

    if ($nTyp == 2)                                                 // Box 3 aus ContractGuardconB3
    {
        $sSql = "   SELECT      *
                                , Box3NameLine1         AS ChartererName
                    FROM        ContractAltGuardconB3
                    WHERE       ID = ". $nGuardconBox3ID ."
                ;";
        $aCharterer = $db->GetDBAssoc($sSql);                       // Query
    }
    else
    {
        switch ($nAktivFilter)
        {
            case 0:                                                 // all
                break;

            case 1:                                                 // active
                $sAktiv  = ' AND Aktiv = 1 ';
                $sDelete = ' AND deleted IS NULL';
                break;

            case 2:                                                 // non active
                $sAktiv  = ' AND Aktiv = 0 ';
                $sDelete = ' AND deleted IS NOT NULL';
                break;
        } // switch

        $db         = new db();                                     // Neues DB Object

        $sSql = "   SELECT      *
                    FROM        Charterer
                    WHERE       ClientID = ". $nReederID ."
                    ". $sAktiv ."
                ;";
        //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $aCharterer = $db->GetDBAssoc($sSql);                       // Query
        $nTyp = $aAltGuardconBox3['Charterer'];                     // Typ Charterer festlegen

        if ((is_countable($aCharterer) ? count($aCharterer) : 0) == 0)                                // Keine Charterer also in client_vessel suchen
        {
            $sSql = "   SELECT      *
                                    , GuardName         AS ChartererName
                        FROM        client_vessels
                        WHERE       fk_client = ". $nReederID ."
                                    AND GuardName != ''
                        ". $sDelete ."
                    ;";
            //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $aCharterer = $db->GetDBAssoc($sSql);                   // Query
            $nTyp = $aAltGuardconBox3['client_vessels'];            // Typ client_vessel festlegen
        }
        unset($db);                                                 // Object zerstoeren
        //ProtocN("LIB: nTyp", $nTyp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }
    return $aCharterer;                                             // Array mit Chartererdaten zurueck
} // GetGuardconAdrBox3()


//---------------------------------------------------------------------------
//- Name        :   GetGuardconAdrBox20                                     -
//- Descript    :   GetGuardconAdrBox20 fuer Contract aus DB lesen          -
//- Args        :   (int)    $nReederID     - Reeder ID                     -
//-                 (int)    $nTyp          - Box Typ (Adresse)             -
//-                 (int)    $nAktivFilter  - Filter                        -
//- Ret-Values  :   (array)  $aCharterer    - Charterer Daten               -
//- created     :    3.05.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetGuardconAdrBox20($nGuardconBox3Typ, $nGuardconBox3ID)
{
    $aBox20Details = [];                                       // Array anlegen
    if ($nGuardconBox3Typ == 2)
    {
        $sSql = "   SELECT      Box20NameLine1          AS Box20Name
                                , Box20NameLine2        AS Box20Co
                                , Box20OfficeLine1      AS Box20Email
                                , Box20OfficeLine2      AS Box20Tel
                                , Box20OfficeLine3      AS Box20Street
                                , Box20OfficeLine4      AS Box20ZipCode
                                , Box20OfficeLine5      AS Box20Town
                                , Box20OfficeLine6      AS Box20Country

                    FROM        ContractAltGuardconB3
                    WHERE       ID = ". $nGuardconBox3ID ."
                ;";
        //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

        $db         = new db();                                     // Neues DB Object
        $aBox20Details = $db->GetDBAssoc($sSql);                    // Query
        unset($db);                                                 // DB Object zerstoeren
    }

    return $aBox20Details;
} // GetGuardconAdrBox20()


//---------------------------------------------------------------------------
//- Name        :   GetGuardconAdrBox3IdByContractId                        -
//- Descript    :   Box 3 ID aus Contract lesen                             -
//- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
//- Ret-Values  :   (int)    $nBox3Id           - Box 3 ID                  -
//- created     :   26.04.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetGuardconAdrBox3IdByContractId($nContractRefId)
{
    $nBox3Id = 0;

    $sSql = "   SELECT      GuardconBox3Id
                FROM        Contracts
                WHERE       ID = ". $nContractRefId ."
                            AND GuardconBox3Typ = 2
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $nBox3Id);
    unset($db);

    return $nBox3Id;
} // GetGuardconAdrBox3IdByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetAdmHtmlTexte                                         -
//- Descript    :   HTML Texte aus DB lesen                                 -
//- Args        :   (int)    $nUID          - User ID                       -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (int)    $nKatId        - Kategorie ID                  -
//- Ret-Values  :   (array)  $aNews         - News Array                    -
//- created     :   10.01.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetAdmHtmlTexte($nUID, $sRoleID, $nKatId, $sOrder = "")
{
    $sWhereAdd = null;
    switch ($sRoleID)
    {
        case CLIENT_REEDER:
            $sWhereAdd = " AND ShowSm = 1  ";
            break;

        case CLIENT_PMSC:
            $sWhereAdd = " AND ShowPmsc = 1 ";
            break;

        case CLIENT_MRQ:
            $sWhereAdd = " AND ShowPmsc = 0 AND ShowSm = 0 ";
            break;

        default:
            break;
    } // switch

    $sSql = "   SELECT      DISTINCT
                            ht.ID
                            , ht.Kategorie
                            , ht.ShowSm
                            , ht.ShowPmsc
                            , ht.HtmlText
                            , DATE_FORMAT(ht.DatumErfasst,  '%d.%m.%Y')     AS  DateCaptured
                            , DATE_FORMAT(ht.ValidFrom, '%d.%m.%Y')         AS  ValidFrom
                            , DATE_FORMAT(ht.ValidTo,   '%d.%m.%Y')         AS  ValidTo
                            , u.fk_company                                  AS  ClientID
                FROM        HtmlTxt                                         AS  ht
                LEFT JOIN   lov_user                                        AS  u   ON  u.User_ID = ". $nUID ."
                WHERE       ht.Aktiv = 1
                            AND CURRENT_TIMESTAMP BETWEEN ht.ValidFrom AND ht.ValidTo
                            AND ht.Kategorie = ". $nKatId ."
                            ". $sWhereAdd ."
                ORDER BY    DateCaptured ". $sOrder ."
            ;";
    //ProtocN("Menu: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();                                             // Neues DB Object
    $aNews  = $db->GetDBAssoc($sSql);                               // Query
    unset($db);                                                     // DB Object zerstoeren

    return $aNews;
} // GetAdmHtmlTexte()


//---------------------------------------------------------------------------
//- Name        :   GetInternalRefNoByContractDbId                          -
//- Descript    :   Contract ID (Lange Version) anhand der Contract DB ID   -
//-                     aus DB lesen                                        -
//- Args        :   (int)    $nContractRefId    - Contract Referenz ID      -
//- Ret-Values  :   (string) $sIntRefNo         - Interne Referenz No       -
//- created     :    7.09.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetInternalRefNoByContractDbId($nContractRefId)
{
    $sIntRefNo = "";

    $sSql = "SELECT IntRefNo FROM Contracts WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sIntRefNo);
    unset($db);

    return $sIntRefNo;
} // GetInternalRefNoByContractDbId()


//---------------------------------------------------------------------------
//- Name        :   GetMfPcaspDokuData                                      -
//- Descript    :   Dokumentenauswahl fuer PCASP im Mission Folder aus      -
//-                     DB lesen                                            -
//- Args        :   (int)   $nContractRefId - Contract Referenz ID          -
//- Ret-Values  :   (array) $aMissionDoku   - PCASP Doku Info Array         -
//- created     :    9.04.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMfPcaspDokuData($nContractRefId)
{
    $sSql   =   "   SELECT      *
                    FROM        MfPcaspDoku
                    WHERE       ContractRefID = ". $nContractRefId ."
                ;";                                                 // Query String
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db             = new db();                                     // Neues DB Object
    $aMissionDoku   = $db->GetDBAssoc($sSql);                       // Query
    unset($db);                                                     // DB Object zerstoeren
    return $aMissionDoku;                                           // Daten zurueck
} // GetMfPcaspDokuData()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspFlagQualification                               -
//- Descript    :   Pcasp Flag Qualification aus DB lesen                   -
//- Args        :   (int)    $nPmscId       - Pmsc ID                       -
//-                 (int)    $nPcaspId      - PCASP ID                      -
//-                 (int)    $nQualiTyp     - Qualification Typ ID          -
//-                 (string) $sCountryID    - Country ID                    -
//- Ret-Values  :   (array) $aFlagQuali     - array mit Default Qualif.     -
//- created     :    6.03.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPcaspFlagQualification($nPmscId, $nPcaspId, $nQualiTyp, $sCountryID = "")
{
    if (($nPmscId > 0) &&
        ($nPcaspId > 0))
    {
        $sCountryID = strval($sCountryID);
        $sAddWhere1 = $sCountryID != "" ? " AND pmt.CountryID = ". $sCountryID ."" : "";

        $sSql = "   SELECT      pfq.*
                                , pmt.TypBezeichnung                            AS TypBezeichnung
                                , pmt.CountryID                                 AS CountryID
                                , pmq.Bezeichnung                               AS QualiBezeichnung
                                , DATE_FORMAT(pfq.QualiValidFrom, '%d.%m.%Y')   AS ValidFrom
                                , DATE_FORMAT(pfq.QualiUntil, '%d.%m.%Y')       AS Until
                                , DATE_FORMAT(pfq.QualiUntil, '%Y%m%d')         AS QualificationUntil
                    FROM        PcaspFlagQualification                          AS pfq
                    LEFT JOIN   PcaspMdTypen                                    AS pmt ON pmt.ID = pfq.QualiTypID
                    LEFT JOIN   PcaspMdQuali                                    AS pmq ON pmq.ID = pfq.QualiID
                    WHERE       pfq.QualiTypID  = ". $nQualiTyp ."
                                AND pfq.QualiPmscID = ". $nPmscId ."
                                AND pfq.QualiPcaspID = ". $nPcaspId ."
                                ". $sAddWhere1 ."
                ;";
    }
    else
    {
        $sSql = "   SELECT      pmq.ID                  AS  ID
                                , pmt.ID                AS  QualiTypID
                                , pmq.Bezeichnung       AS  QualiBezeichnung
                                , pmt.TypBezeichnung    AS  TypBezeichnung
                                , pmt.CountryID         AS  CountryID
                    FROM        PcaspMdQuali            AS  pmq
                    LEFT JOIN   PcaspMdTypen            AS  pmt ON pmt.ID = pmq.TypID
                    WHERE       TypID = 1
                ;";
    }
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aFlagQuali = $db->GetDBAssoc($sSql);
    unset($db);

    return $aFlagQuali;
} // GetPcaspFlagQualification()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspIntQualiApprovedFlag                            -
//- Descript    :   Int. Qualification Approved Flag aus DB lesen           -
//- Args        :   (int)    $nPcaspId      - PCASP ID                      -
//- Ret-Values  :   (int)    $nIntQualiAppr - Approved Flag                 -
//- created     :   16.04.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPcaspIntQualiApprovedFlag($nPcaspId)
{
    $nIntQualiAppr = 0;

    $sSql = "   SELECT      pqts.Approved
                FROM        PcaspQualiTypStamm      AS  pqts
                WHERE       pqts.QualiTypID = 1
                            AND pqts.PcaspID = ". $nPcaspId ."
                            AND pqts.Aktiv = 1
            ;";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nIntQualiAppr);
    unset($db);

    return $nIntQualiAppr;
} // GetPcaspIntQualiApprovedFlag()


//---------------------------------------------------------------------------
//- Name        :   GetProvisionalInvoiceIdByContractRefId                  -
//- Descript    :   Provisional Invoice Id aus DB lesen                     -
//- Args        :   (int)    $nContractRefId        - Contract Ref ID       -
//- Ret-Values  :   (int)    $nProvisionalInvoiceId - Final Invoice DB ID   -
//- created     :    5.11.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetProvisionalInvoiceIdByContractRefId($nContractRefId)
{
    $nProvisionalInvoiceId = "";

    $sSql = "   SELECT  ID
                FROM    InvoiceProvisional
                WHERE   ContractRefID = ". $nContractRefId ."
            ;";
    //ProtocN("LIB: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $nProvisionalInvoiceId);
    unset($db);

    $nProvisionalInvoiceId = $nProvisionalInvoiceId == "" ? 0 : $nProvisionalInvoiceId;

    return $nProvisionalInvoiceId;
} // GetProvisionalInvoiceIdByContractRefId()


//---------------------------------------------------------------------------
//- Name        :   GetGmtTimeDiff                                          -
//- Descript    :   GMT Time Diff fuer Boarding + Dropoff aus DB lesen      -
//- Args        :   (int)   $nBoardingPmscPointId   - Boarding PMSC Point ID-
//-                 (int)   $nDropoffPointId        - Dropoff Point ID      -
//- Ret-Values  :   (array) $aGmtTimes              - Array mit GMT Zeiten  -
//- created     :   14.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetGmtTimeDiff($nBoardingPmscPointId, $nDropoffPointId)
{
    $aGmtTimes = [];
    $nBoardingGmt = 0;
    $sSql   = " SELECT GMT_Offset FROM PMSC_points  WHERE ID = ". $nBoardingPmscPointId .";";
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $nBoardingGmt);

    $nDropoffGmt = 0;
    $sSql   = " SELECT GMT_Offset FROM dropoffs     WHERE ID = ". $nDropoffPointId .";";
    $aDbData = $db->GetSqlValue($sSql, $nDropoffGmt);
    unset($db);

    $aGmtTimes['GmtBoarding'] = $nBoardingGmt;
    $aGmtTimes['GmtDropoff']  = $nDropoffGmt;

    return $aGmtTimes;
} // GetGmtTimeDiff()


//---------------------------------------------------------------------------
//- Name        :   GetGroupByUserId                                        -
//- Descript    :   Ermitteln der Gruppe aufgrund der Benutzer ID           -
//- Args        :   (int)    $nUserID       - User ID                       -
//-                 (string) $sGruppe       - Gruppenbezeichnung            -
//- Ret-Values  :   keine (void)                                            -
//- created     :    8.09.2010 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function GetGroupByUserId($nUserID)
{
    $sGruppe = "";
    $sSql = "SELECT position FROM lov_user WHERE User_ID='". $nUserID ."';";
//  ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aArray = $db->GetSqlValue($sSql, $sGruppe);
    unset($db);

    return $sGruppe;
} // GetGroupByUserId()


//---------------------------------------------------------------------------
//- Name        :   GetGuardconSpecialData                                  -
//- Descript    :   Guardcon Daten aus DB lesen                             -
//- Args        :   (int)    $nContractRefID    - Contract Ref ID           -
//- Ret-Values  :   (array)  $aGuardconData     - Array mit Guardcon Daten  -
//- created     :   20.09.2016 - B. Fischer                                 -
//- change      :    8.05.2017 - B. Fischer                                 -
//-                     - Box9EmbDate eingebunden                           -
//---------------------------------------------------------------------------

function GetGuardconSpecialData($nContractRefId)
{
    $sSql       = " SELECT      *
                                , DATE_FORMAT(Box9EmbDate, '%d.%m.%Y')      AS  EmbDate
                                , DATE_FORMAT(Box9EmbDate, '%H:%i:%s')      AS  EmbTime
                    FROM        GuardconSpecial
                    WHERE       ContractRefID = ". $nContractRefId ."
                ;";
    //ProtocN("AdmGuardconP1Change: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aGuardconData  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aGuardconData;
} // GetGuardconSpecialData()


//---------------------------------------------------------------------------
//- Name        :   GetHoursFromTime                                        -
//- Descript    :   Gibt die Stunden vom Zeitstring (HH:MM) zurueck         -
//- Args        :   (string) $sTime         - Zeitstring                    -
//- Ret-Values  :   (string) $sHours        - Stunden                       -
//- created     :    1.08.2013 - B. Fischer                                 -
//- change      :   19.09.2016 - B. Fischer                                 -
//-                     - split auf preg_split umgestellt                   -
//---------------------------------------------------------------------------

function GetHoursFromTime($sTime)
{
    $aZeit = preg_split('/[\:\.\-\/]+/', (string) $sTime, -1, PREG_SPLIT_DELIM_CAPTURE);
    return $aZeit[0];
} // GetHoursFromTime()


//---------------------------------------------------------------------------
//- Name        :   GetInvPart                                              -
//- Descript    :   Erzeugen der Invoice Parts Arrays                       -
//-                 Es wird aus einem String ein Arraynamen erzeugt und     -
//-                     diese Name zu einer Arrayvariablen gemacht          -
//- Args        :   (string) $sInvLabe      - Invoice Label                 -
//- Ret-Values  :   (array)  $aInvPartLabel - Array mit Invoice Daten       -
//- created     :    5.02.2013 - B. Fischer                                 -
//- change      :    4.07.2013 - B. Fischer                                 -
//-                     - Stand by time zugefuegt                           -
//-                 10.10.2013 - B. Fischer                                 -
//-                     - Feld MobiliFlight zugefuegt                       -
//-                 13.06.2014 - B. Fischer                                 -
//-                     - aMobilie + aDemobilie Bezeichnung geaendert zu    -
//-                             Transfer fee                                -
//-                 30.06.2014 - B. Fischer                                 -
//-                     - Time related other costs $aTrOther zugefuegt      -
//---------------------------------------------------------------------------

function GetInvPart($sInvLabel)
{
    $aOther = [];
    $aInvPartLabel = "a".$sInvLabel;

    $aOther[0]['Name']      = "Other fixed fees:";
    $aOther[1]['Text']      = "-input-";
    $aOther[1]['Step']      = "USD";
    $aOther[1]['StepArt']   = USD;
    $aOther[1]['Field']     = "Other1";
    $aOther[2]['Text']      = "-input-";
    $aOther[2]['Step']      = "USD";
    $aOther[2]['StepArt']   = USD;
    $aOther[2]['Field']     = "Other2";
    $aOther[3]['Text']      = "-input-";
    $aOther[3]['Step']      = "USD";
    $aOther[3]['StepArt']   = USD;
    $aOther[3]['Field']     = "Other3";
    $aOther[4]['Text']      = "-input-";
    $aOther[4]['Step']      = "USD";
    $aOther[4]['StepArt']   = USD;
    $aOther[4]['Field']     = "Other4";


    return ${$aInvPartLabel};
} // GetInvPart()


//---------------------------------------------------------------------------
//- Name        :   GetKndImage                                             -
//- Descript    :   Ermitteln der Kundengrafik anhand der User ID           -
//- Args        :   (int)  $nUserId         - User ID                       -
//- Ret-Values  :   (string) $sImageFile    - Name der Grafik Datei         -
//- created     :   29.11.2012 - B. Fischer                                 -
//- change      :   14.11.2013 - B. Fischer                                 -
//-                     - Wenn kein Imagefile vorhanden, MRQ als default    -
//---------------------------------------------------------------------------

function GetKndImage($nUserId)
{
    $sImageFile = "";

    $sSql = "   SELECT      ImageFile
                FROM        lov_clients AS  lc
                LEFT JOIN   lov_user    AS  lu  ON lu.fk_company = lc.ID
                WHERE       User_ID = ". $nUserId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $dummy = $db->GetSqlValue($sSql, $sImageFile);
    unset($db);

    if ($sImageFile == "")
        $sImageFile = "mrq.jpg";

    return $sImageFile;
} // GetKndImage()


//---------------------------------------------------------------------------
//- Name        :   GetLogisticPortNameById                                 -
//- Descript    :   Logistic Portname anhand der ID aus DB lesen            -
//- Args        :   (int)    $nPortId       - Port ID                       -
//- Ret-Values  :   (string) $sPort         - Port Name                     -
//- created     :    7.05.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetLogisticPortNameById($nPortId)
{
    $sPort = "";
    $sSql = "SELECT PortName FROM LogisticPorts WHERE PortID='". $nPortId ."';";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sPort);
    unset($db);

    return $sPort;
} // GetLogisticPortNameById()


//---------------------------------------------------------------------------
//- Name        :   GetMailEmpfaengerBestehendenContract                    -
//- Descript    :   Ermitteln der eMail Empfaenger eines bestehenden        -
//-                     Contracts                                           -
//- Args        :   (int)    $nContrRefId       - Contract Referenz ID      -
//-                 (string) $sRoleID           - Role ID                   -
//- Ret-Values  :   (array)  $aMails            - Array mit Mailadressen    -
//- created     :    7.08.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleID)
{
    $sSql = null;
    $sLeftJoin  = "";
    $aMails     = [];

    if (($sRoleID == CLIENT_BROKER) ||                      // Broker
        ($sRoleID == CLIENT_REEDER))                        // oder Reeder
    {
//---
//- Mail an PMSC
//---
        $sSql = "   SELECT      lc.Email        AS  Email1,
                                lc.Name         AS  Name1
                    FROM        Contracts       AS  c
                    LEFT JOIN   lov_clients     AS  lc  ON  lc.ID = c.fk_pmsc
                    WHERE       c.ID = ". $nContrRefId ."
                ;";
    }
    elseif ($sRoleID == CLIENT_PMSC)                        // Pmsc
    {
//---
//- Mail an Shipmanager
//---
        $sSql = "   SELECT      lc.Email        AS  Email1,
                                lc.Name         AS  Name1
                    FROM        Contracts       AS  c
                    LEFT JOIN   lov_clients     AS  lc  ON  lc.ID = c.CompanyID
                    WHERE       c.ID = ". $nContrRefId ."
                ;";
    }
    elseif ($sRoleID == "all")                              // an Alle
    {
//---
//- Mail an PMSC + Shipmanager
//---
        $sSql = "   SELECT      lc1.Email       AS  Email1,
                                lc1.Name        AS  Name1,
                                lc2.Email       AS  Email2,
                                lc2.Name        AS  Name2
                    FROM        Contracts       AS  c
                    LEFT JOIN   lov_clients     AS  lc1 ON  lc1.ID = c.fk_pmsc
                    LEFT JOIN   lov_clients     AS  lc2 ON  lc2.ID = c.CompanyID
                    WHERE       c.ID = ". $nContrRefId ."
                ;";
    }
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db     = new db();
    $aMails = $db->GetDBAssoc($sSql);
    unset($db);

    return $aMails;
} // GetMailEmpfaengerBestehendenContract()


//---------------------------------------------------------------------------
//- Name        :   GetMailEmpfaengerInvoice                                -
//- Descript    :   Ermitteln der eMail Empfaenger einer Invoice            -
//- Args        :   (int)    $nContrRefId       - Contract Referenz ID      -
//-                 (string) $sRoleID           - Role ID                   -
//- Ret-Values  :   (array)  $aMails            - Array mit Mailadressen    -
//- created     :    7.08.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMailEmpfaengerInvoice($nContrRefId, $sRoleID)
{
    $sSql       = "";
    $aMails     = [];

    if (($sRoleID == CLIENT_BROKER) ||                              // Broker
        ($sRoleID == CLIENT_REEDER))                                // oder Reeder
    {
//---
//- Mail an PMSC
//---
        $sSql = "   SELECT      lc.Name         AS  Name1
                                , lc.InvoiceTo  AS  Email1
                    FROM        Contracts       AS  c
                    LEFT JOIN   lov_clients     AS  lc  ON  lc.ID = c.fk_pmsc
                    WHERE       c.ID = ". $nContrRefId ."
                ;";
    }
    elseif ($sRoleID == CLIENT_PMSC)                                // Pmsc
    {
//---
//- Mail an Shipmanager
//---
        $sSql = "   SELECT      lc.Name         AS  Name1
                                , lc.InvoiceTo  AS  Email1
                    FROM        Contracts       AS  c
                    LEFT JOIN   lov_clients     AS  lc  ON  lc.ID = c.CompanyID
                    WHERE       c.ID = ". $nContrRefId ."
                ;";
    }
    elseif ($sRoleID == "all")                              // an Alle
    {
//---
//- Mail an Shipmanager + PMSC
//---
        $sSql = "   SELECT      lc1.Email       AS  Email1,
                                lc1.Name        AS  Name1,
                                lc2.Email       AS  Email2,
                                lc2.Name        AS  Name2
                    FROM        Contracts       AS  c
                    LEFT JOIN   lov_clients     AS  lc1 ON  lc1.ID = c.fk_pmsc
                    LEFT JOIN   lov_clients     AS  lc2 ON  lc2.ID = c.CompanyID
                    WHERE       c.ID = ". $nContrRefId ."
                ;";
    }
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

    if ($sSql != "")
    {
        $db     = new db();
        $aMails = $db->GetDBAssoc($sSql);
        unset($db);
    }

    return $aMails;
} // GetMailEmpfaengerInvoice()


//---------------------------------------------------------------------------
//- Name        :   GetMailEmpfaengerMrq                                    -
//- Descript    :   Ermitteln eMail Empfaenger von MRQ                      -
//- Args        :   (string) $sGroup    - MRQ Gruppe                        -
//- Ret-Values  :   (array)  $aMails    - Array mit Mailadressen            -
//- created     :   21.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMailEmpfaengerMrq($sGroup)
{
    $aMails = [];

    $sSql = "   SELECT  eMail
                FROM    lov_user
                WHERE   position = '". $sGroup ."'
                        AND Status = 1
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aMails = $db->GetDBAssoc($sSql);
    unset($db);

    return $aMails;
} // GetMailEmpfaengerMrq()


//---------------------------------------------------------------------------
//- Name        :   GetMailEmpfaengerNeuerContract                          -
//- Descript    :   Ermitteln der beteiligten eMail Empfaenger eines neuen  -
//-                     Contracts                                           -
//- Args        :   (int)    $nContrRefId       - Contract Referenz ID      -
//-                 (bool)   $bNotOwn           - Eigenen Contract auslassen-
//-                 (bool)   $bOnlyMyOwn        - Nur Adr vom eigenen Contr.-
//- Ret-Values  :   (array)  $aMails            - Array mit Mailadressen    -
//- created     :    7.08.2013 - B. Fischer                                 -
//- change      :    7.09.2015 - B. Fischer                                 -
//-                     - $bNotOwn zugefuegt                                -
//-                 14.09.2015 - B. Fischer                                 -
//-                     - $bOnlyMyOwn zugefuegt                             -
//---------------------------------------------------------------------------

function GetMailEmpfaengerNeuerContract($nContrRefId, $bNotOwn = false, $bOnlyMyOwn = false)
{
    $aMails = [];

    $sAddWhere = $bNotOwn == true ? " AND c.ID != ". $nContrRefId ." " : "";
    $sAddWhere2 = $bOnlyMyOwn == true ? " AND c.ID = ". $nContrRefId ." " : "";

    $sSql = "   SELECT      lc.Email,
                            lc.Name
                FROM        Contracts       AS  c
                LEFT JOIN   lov_clients     AS  lc  ON  lc.ID = c.fk_pmsc
                WHERE       SCNo = (SELECT SCNo FROM Contracts WHERE ID = ". $nContrRefId .")
                            ". $sAddWhere ."
                            ". $sAddWhere2 ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aMails = $db->GetDBAssoc($sSql);
    unset($db);

    return $aMails;
} // GetMailEmpfaengerNeuerContract()


//---------------------------------------------------------------------------
//- Name        :   GetMenuAccess                                           -
//- Descript    :   Ermitteln des Rechts zum Aufruf eines Menuepunktes      -
//- Args        :   (int)  $nMenuID     - Menue ID                          -
//-                 (int)  $nUID        - User ID                           -
//- Ret-Values  :   (int)  $sAuth       - Schreibrechtwert                  -
//- created     :    1.11.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMenuAccess($nMenuID, $nUID)
{
    $sAuth = "";
    $sSql = "SELECT Activ FROM Berechtigungen WHERE UserID=". $nUID ." AND MenuID=". $nMenuID .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $dummy = $db->GetSqlValue($sSql, $sAuth);
    unset($db);

    return $sAuth;
} // GetMenuAccess()


//---------------------------------------------------------------------------
//- Name        :   GetMenuDataFromDb                                       -
//- Descript    :   Liest die Menuedaten aus der Datenbank aus              -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   (array) $aDbData    - Array mit Menuedaten aus DB       -
//- created     :    1.11.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMenuDataFromDb($sRole = '', $nID = 0)
{
    $bDeb = false;

    if ($nID > 0)
    {
        $sSql       = "SELECT * FROM Menu WHERE ID=". $nID ." ORDER BY Spalte, Line;";
    }
    else
    {
        if ($sRole == '')
            $sSql       = "SELECT * FROM Menu WHERE role IS NULL ORDER BY Spalte, Line;";
        else
            $sSql       = "SELECT * FROM Menu WHERE role = '".$sRole."' ORDER BY Spalte, Line;";
    }
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $bDeb == true ? protoc("Menu.php - GetMenuDataFromDb: sSql", $sSql, DEBUG_LOGFILE) : "";

    $db = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);

    return $aDbData;
} // GetMenuDataFromDb()


//---------------------------------------------------------------------------
//- Name        :   GetMenuID                                               -
//- Descript    :   Menu ID mittels der php Seite ermitteln.                -
//- Args        :   (string) $sPhpPage      - PHP Seitenname                -
//-                 (string) $sRoleID       - Role ID                       -
//- Ret-Values  :   (string) $sMenuId       - Menu ID                       -
//- created     :    1.11.2011 - B. Fischer                                 -
//- changes     :    9.12.2014 - B. Fischer                                 -
//-                     - sRole zugefuegt                                   -
//---------------------------------------------------------------------------

function GetMenuID($sPhpPage, $sRole)
{
    $sAddWhere = $sRole == CLIENT_MRQ ? " AND role IS NULL " : "AND role = '". $sRole ."'";

    $sMenuId = "";
    $sSql = "   SELECT  ID  FROM Menu
                WHERE   Link='". $sPhpPage ."'
                        ". $sAddWhere ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db = new db();
    $dummy = $db->GetSqlValue($sSql, $sMenuId);
    unset($db);

    return $sMenuId;
} // GetMenuID()


//---------------------------------------------------------------------------
//- Name        :   GetMinutesFromTime                                      -
//- Descript    :   Gibt die Minuten vom Zeitstring (HH:MM) zurueck         -
//- Args        :   (string) $sTime         - Zeitstring                    -
//- Ret-Values  :   (string) $sMinutes      - Minuten                       -
//- created     :    1.08.2013 - B. Fischer                                 -
//- change      :   19.09.2016 - B. Fischer                                 -
//-                     - von split() auf preg_split() umgestellt           -
//---------------------------------------------------------------------------

function GetMinutesFromTime($sTime)
{
    $aZeit = preg_split('/[\:\.\-\/]+/', (string) $sTime, -1, PREG_SPLIT_DELIM_CAPTURE);
    return $aZeit[1];
} // GetMinutesFromTime()


//---------------------------------------------------------------------------
//- Name        :   GetNewPcaspFlagQualification                            -
//- Descript    :   Pcasp Flag Qualification aus DB lesen, die noch nicht   -
//-                     fuer einen PCASP gespeichert wurden.                -
//-                     Nachtraeglich aufgenommene Quali im Stammdaten      -
//- Args        :   (int)    $nPmscId       - Pmsc ID                       -
//-                 (int)    $nPcaspId      - PCASP ID                      -
//-                 (int)    $nQualiTyp     - Qualification Typ ID          -
//-                 (string) $sCountryID    - Country ID (optional)         -
//- Ret-Values  :   (array) $aNewFlagQuali  - array mit Default Qualif.     -
//- created     :    7.11.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetNewPcaspFlagQualification($nPmscId, $nPcaspId, $nQualiTyp, $sCountryID = "")
{
    $sSql = "   SELECT      pmq.ID              AS  NewID
                            , pmq.Bezeichnung   AS  QualiBezeichnung
                            , ''                AS  ValidFrom
                            , ''                AS  Until
                            , ''                AS  QualiApproved
                            , pmq.TypID         AS  QualiTypID
                FROM        PcaspMdQuali        AS  pmq
                WHERE       TypID = ". $nQualiTyp ."
                            AND pmq.ID NOT IN ( SELECT      QualiID
                                                FROM        PcaspFlagQualification AS pfq
                                                WHERE       pfq.QualiTypID = ". $nQualiTyp ."
                                                            AND pfq.QualiPmscID = ". $nPmscId ."
                                                            AND pfq.QualiPcaspID = ". $nPcaspId ."
                                                )
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aNewFlagQuali  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aNewFlagQuali;
} // GetNewPcaspFlagQualification()


//---------------------------------------------------------------------------
//- Name        :   GetNewsUnSeen                                           -
//- Descript    :   Ungelesene News in Array schreiben                      -
//-                     Filtert die gelesenen News raus                     -
//- Args        :   (int)    $nUID          - User ID                       -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (int)    $nKatId        - Kategorie ID                  -
//-                 (array)  $aNews         - News Array                    -
//- Ret-Values  :   (array)  $aNewsTexte    - News Array                    -
//- created     :   10.01.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetNewsUnSeen($nUID, $nRoleID, $nKatId, $aNews)
{
    $aNewsTexte = [];                                          // Array Buffer

    foreach ($aNews AS $nKey => $aNewsEntry)                        // News durchlaufen
    {
        if (IsNewSeen($nUID, $nRoleID, $nKatId, $aNewsEntry) == false)  // gelesen
            $aNewsTexte[] = $aNewsEntry;                            //  Nein - uebernehmen
        else                                                        // gelesen
            continue;                                               //  Ja - uebergehen
    } // foreach

    return $aNewsTexte;                                             // Array zurueck
} // GetNewsSeen()


//---------------------------------------------------------------------------
//- Name        :   GetNoticeHistory                                        -
//- Descript    :   Notice History Texte zum Contract aus DB lesen          -
//- Args        :   (int)    $nCDBID            - Contract ID               -
//-                 (string) $sSort             - Sortierfolge              -
//- Ret-Values  :   (string) $sSaveContractText - Contract History Text     -
//- created     :   14.11.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetNoticeHistory($nCDBID, $sSort = "DESC")
{
    $sSqlNotice = "SELECT * FROM ContractNotice WHERE ContractRefID = ". $nCDBID ." ORDER BY NoticeID ". $sSort .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aNoticeHistory = $db->GetDBAssoc($sSqlNotice);
    unset($db);

    return $aNoticeHistory;
} // GetNoticeHistory()


//---------------------------------------------------------------------------
//- Name        :   GetOceanRegionByContractId                              -
//- Descript    :   Ocean Region aus Contract lesen                         -
//- Args        :   (int) $nContractRefId   - Contract Ref ID               -
//- Ret-Values  :   (int) $nRet             - Return Wert                   -
//- created     :    1.07.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetOceanRegionByContractId($nContractRefId)
{
    $nDefIdx = 1;                                                   // Default Index
    $sSql = "   SELECT      Westafrica, IndianOcean
                FROM        Contracts
                WHERE       ID = ". $nContractRefId ."
            ;";                                                     // Query String
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);    // Debug Mode
    $db         = new db();                                         // Neues DB Object
    $aOceanReg  = $db->GetDBAssoc($sSql);                           // Query
    unset($db);                                                     // DB Object zerstoeren
    if((is_countable($aOceanReg) ? count($aOceanReg) : 0) == 0) {
        return 0;
    }
    $nRet = $aOceanReg[$nDefIdx]['Westafrica'] == 1 ? WESTAFRICA : ($aOceanReg[$nDefIdx]['IndianOcean'] == 1 ? INDIANOCEAN : 0);
    return $nRet;
} // GetOceanRegionByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetOperationsByClientId                                 -
//- Descript    :   Operations Anhand der Client ID aus DB lesen            -
//- Args        :   (int)    $nClientId         - Client ID                 -
//- Ret-Values  :   (string) $sOperations       - Operations                -
//- created     :   25.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetOperationsByClientId($nClientId)
{
    $sOperations = "";

    $sSql = "   SELECT  Operations
                FROM    lov_clients AS  lc
                WHERE   ID = ". $nClientId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sOperations);
    unset($db);

    return $sOperations;
} // GetOperationsByClientId()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspLanguageDetails                                 -
//- Descript    :   Language Details aus DB lesen                           -
//- Args        :   (int)   $nPmscId        - Pmsc ID                       -
//-                 (int)   $nDsId          - Datensatz ID                  -
//- Ret-Values  :   (array) $aLangDetails   - Array mit Language Details    -
//- created     :   30.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPcaspLanguageDetails($nPcaspId, $nDsId = 0)
{
    $sWhereAdd = "";                                                // Where Add string

    if ($nDsId > 0)                                                 // Datensatz mit ID lesen
        $sWhereAdd = "AND pl.ID = ". $nDsId ."";                    // WHERE erweitern

    $sSql = "   SELECT      pl.ID                           AS  ID
                            , pl.PcaspID                    AS  PcaspID
                            , pl.PmscID                     AS  PmscID
                            , pl.LangKey                    AS  LangKey
                            , pl.Lang                       AS  Lang
                            , pl.LangFluent                 AS  LangFluent
                            , pl.LangModerate               AS  LangModerate
                            , pl.LangBasic                  AS  LangBasic
                FROM        PcaspLanguage                   AS pl
                WHERE       pl.PcaspID = ". $nPcaspId ."
                            ". $sWhereAdd ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aLangDetails   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aLangDetails;
} // GetPcaspLanguageDetails()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspQualificationDetails                            -
//- Descript    :   Qualification Details aus DB lesen                      -
//- Args        :   (int)   $nPcaspId       - Pcasp ID                      -
//-                 (int)   $nDsId          - Datensatz ID                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :    6.02.2014 - B. Fischer                                 -
//- change      :    6.03.2014 - B. Fischer                                 -
//-                     - QualiApproved zugefuegt                           -
//---------------------------------------------------------------------------

function GetPcaspQualificationDetails($nPcaspId, $nDsId = 0)
{
    $sWhereAdd = "";                                                // Where Add string

    if ($nDsId > 0)                                                 // Datensatz mit ID lesen
        $sWhereAdd = "AND pv.ID = ". $nDsId ."";                    // WHERE erweitern

    $sSql = "   SELECT      pq.ID                                           AS  ID
                            , pq.PcaspID                                    AS  PcaspID
                            , pq.PmscID                                     AS  PmscID
                            , pq.QualiKey                                   AS  QualiKey
                            , pq.Qualification                              AS  Qualification
                            , pq.QualiFileName                              AS  QualiFileName
                            , pq.QualiFileComment                           AS  QualiFileComment
                            , pq.QualiFileTyp                               AS  QualiFileTyp
                            , pq.QualiApproved                              AS  QualiApproved
                            , DATE_FORMAT(pq.QualiValidFrom, '%d.%m.%Y')    AS  QualiValidFrom
                            , DATE_FORMAT(pq.QualiUntil, '%d.%m.%Y')        AS  QualiUntil
                            , DATE_FORMAT(pq.QualiDateUpload, '%d.%m.%Y')   AS  QualiDateUpload
                            , DATE_FORMAT(pq.QualiUntil, '%Y%m%d')          AS  QualificationUntil

                FROM        PcaspQualification                              AS pq
                WHERE       pq.PcaspID = ". $nPcaspId ."
                            AND pq.active = 1
                            ". $sWhereAdd ."
                ORDER BY    pq.QualiKey
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aQualiDetails  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aQualiDetails;
} // GetPcaspQualificationDetails()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspSmbDetails                                      -
//- Descript    :   Seamansbook Details aus DB lesen                        -
//- Args        :   (int)   $nPmscId        - Pmsc ID                       -
//-                 (int)   $nDsId          - Datensatz ID                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :    6.05.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPcaspSmbDetails($nPmscId, $nDsId = 0)
{
    $sWhereAdd = "";                                                // Where Add string

    if ($nDsId > 0)                                                 // Datensatz mit ID lesen
        $sWhereAdd = "AND pv.ID = ". $nDsId ."";                    // WHERE erweitern

    $sSql = "   SELECT      pv.ID                                       AS  ID
                            , pv.PcaspID                                AS  PcaspID
                            , pv.PmscID                                 AS  PmscID
                            , pv.SmbKey                                 AS  SmbKey
                            , pv.Smb                                    AS  Smb
                            , pv.SmbFileName                            AS  SmbFileName
                            , pv.SmbFileComment                         AS  SmbFileComment
                            , pv.SmbFileTyp                             AS  SmbFileTyp
                            , pv.SmbApproved                            AS  SmbApproved
                            , DATE_FORMAT(pv.SmbValidFrom, '%d.%m.%Y')  AS  SmbValidFrom
                            , DATE_FORMAT(pv.SmbUntil, '%d.%m.%Y')      AS  SmbUntil
                            , DATE_FORMAT(pv.SmbDateUpload, '%d.%m.%Y') AS  SmbDateUpload

                FROM        PcaspSmb                                    AS pv
                WHERE       pv.PcaspID = ". $nPmscId ."
                            AND pv.SmbActive = 1
                            ". $sWhereAdd ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aSmbDetails    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aSmbDetails;
} // GetPcaspSmbDetails()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspSmCardDetails                                   -
//- Descript    :   SeamansCard Details aus DB lesen                        -
//- Args        :   (int)   $nPmscId        - Pmsc ID                       -
//-                 (int)   $nDsId          - Datensatz ID                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :   22.08.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPcaspSmCardDetails($nPmscId, $nDsId = 0)
{
    $sWhereAdd = "";                                                // Where Add string

    if ($nDsId > 0)                                                 // Datensatz mit ID lesen
        $sWhereAdd = "AND pv.ID = ". $nDsId ."";                    // WHERE erweitern

    $sSql = "   SELECT      pv.ID                                           AS  ID
                            , pv.PcaspID                                    AS  PcaspID
                            , pv.PmscID                                     AS  PmscID
                            , pv.SmCardKey                                  AS  SmCardKey
                            , pv.SmCard                                     AS  SmCard
                            , pv.SmCardFileName                             AS  SmCardFileName
                            , pv.SmCardFileComment                          AS  SmCardFileComment
                            , pv.SmCardFileTyp                              AS  SmCardFileTyp
                            , pv.SmCardApproved                             AS  SmCardApproved
                            , DATE_FORMAT(pv.SmCardValidFrom, '%d.%m.%Y')   AS  SmCardValidFrom
                            , DATE_FORMAT(pv.SmCardUntil, '%d.%m.%Y')       AS  SmCardUntil
                            , DATE_FORMAT(pv.SmCardDateUpload, '%d.%m.%Y')  AS  SmCardDateUpload

                FROM        PcaspSmb                                    AS pv
                WHERE       pv.PcaspID = ". $nPmscId ."
                            AND pv.SmCardActive = 1
                            ". $sWhereAdd ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aSmCardDetails = $db->GetDBAssoc($sSql);
    unset($db);

    return $aSmCardDetails;
} // GetPcaspSmCardDetails()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspStammdaten                                      -
//- Descript    :   PCASP Stammdaten aus DB lesen                           -
//- Args        :   (int)   $nPmscId            - PMSC ID                   -
//-                 (int)   $nDsId              - Datensatz ID              -
//-                 (int)   $nPcaspAktiv        - De-/Aktiv Filter          -
//- Ret-Values  :   (array) $aPcaspStammMsg     - Stammdaten aus DB         -
//- created     :   30.08.2013 - B. Fischer                                 -
//- change      :   20.08.2014 - B. Fischer                                 -
//-                     - PassDateIssued2 + PassDateIssued2 zugefuegt       -
//-                  7.11.2014 - B. Fischer                                 -
//-                     - CvValidFrom zugefuegt                             -
//-                 13.11.2014 - B. Fischer                                 -
//-                     - $nPcaspAktiv zugefuegt                            -
//-                     - $sWhereAdd zugefuegt                              -
//-                 18.01.2018 - B. Fischer                                 -
//-                     - PcaspStammID zugefuegt                            -
//-                  6.02.2018 - B. Fischer                                 -
//-                     - StatusChanged mit aus DB abfragen                 -
//---------------------------------------------------------------------------

function GetPcaspStammdaten($nPmscId, $nDsId = 0, $nPcaspAktiv = 1)
{
    $sWhereAdd = $nPcaspAktiv < 2 ? " AND PcaspAktiv = ". $nPcaspAktiv ." " : "";

    if (($nPmscId > 0) && ($nDsId > 0))
    {
        $sWhere = "WHERE PmscID = ". $nPmscId ."
                         AND ID = ". $nDsId ."";
    }
    elseif (($nPmscId > 0) && ($nDsId == 0))
    {
        $sWhere = "WHERE PmscID = ". $nPmscId ."";
    }
    elseif (($nPmscId == 0) && ($nDsId > 0))
    {
        $sWhere = "WHERE ID = ". $nDsId ."";
    }
    else
        return [];

    $sSql = "   SELECT      *
                            , DATE_FORMAT(EmployeeSince, '%d.%m.%Y')            AS  EmployeeSince
                            , DATE_FORMAT(ContractorSince, '%d.%m.%Y')          AS  ContractorSince
                            , DATE_FORMAT(PassDateIssued, '%d.%m.%Y')           AS  PassDateIssued
                            , DATE_FORMAT(PassValidUntil, '%d.%m.%Y')           AS  PassValidUntil
                            , DATE_FORMAT(PassDateIssued2, '%d.%m.%Y')          AS  PassDateIssued2
                            , DATE_FORMAT(PassValidUntil2, '%d.%m.%Y')          AS  PassValidUntil2
                            , DATE_FORMAT(Birthday, '%d.%m.%Y')                 AS  Birthday
                            , DATE_FORMAT(YellowFeaverDate, '%d.%m.%Y')         AS  YellowFeaverDate
                            , DATE_FORMAT(YellowFeaverUntil, '%d.%m.%Y')        AS  YellowFeaverUntil
                            , DATE_FORMAT(CholeraDate, '%d.%m.%Y')              AS  CholeraDate
                            , DATE_FORMAT(CholeraUntil, '%d.%m.%Y')             AS  CholeraUntil
                            , DATE_FORMAT(HepatitisDate, '%d.%m.%Y')            AS  HepatitisDate
                            , DATE_FORMAT(CvValidFrom, '%d.%m.%Y')              AS  CvValidFrom
                            , DATE_FORMAT(StatusChanged, '%d.%m.%Y - %H:%i')    AS  StatusChanged
                            , '". $nPmscId ."'  AS PcaspStammID

                FROM        PcaspStammdaten
                ". $sWhere ."
                ". $sWhereAdd ."
                ORDER BY    FamilyName
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db             = new db();
    $aPcaspStamm    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPcaspStamm;
} // GetPcaspStammdaten()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspVaccinationDetails                                  -
//- Descript    :   Vaccination Details aus DB lesen                        -
//- Args        :   (int)   $nPmscId        - Pmsc ID                       -
//-                 (int)   $nDsId          - Datensatz ID                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :    5.02.2014 - B. Fischer                                 -
//- change      :    6.03.2014 - B. Fischer                                 -
//-                     - QualiApproved zugefuegt                           -
//---------------------------------------------------------------------------

function GetPcaspVaccinationDetails($nPmscId, $nDsId = 0)
{
    $sWhereAdd = "";                                                // Where Add string

    if ($nDsId > 0)                                                 // Datensatz mit ID lesen
        $sWhereAdd = "AND pv.ID = ". $nDsId ."";                    // WHERE erweitern

    $sSql = "   SELECT      pv.ID                                       AS  ID
                            , pv.PcaspID                                AS  PcaspID
                            , pv.PmscID                                 AS  PmscID
                            , pv.VacKey                                 AS  VacKey
                            , pv.Vaccination                            AS  Vaccination
                            , pv.VacFileName                            AS  VacFileName
                            , pv.VacFileComment                         AS  VacFileComment
                            , pv.VacFileTyp                             AS  VacFileTyp
                            , pv.VacApproved                            AS  VacApproved
                            , DATE_FORMAT(pv.VacValidFrom, '%d.%m.%Y')  AS  VacValidFrom
                            , DATE_FORMAT(pv.VacUntil, '%d.%m.%Y')      AS  VacUntil
                            , DATE_FORMAT(pv.VacDateUpload, '%d.%m.%Y') AS  VacDateUpload

                FROM        PcaspVaccination                            AS pv
                WHERE       pv.PcaspID = ". $nPmscId ."
                            AND pv.active = 1
                            ". $sWhereAdd ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db                     = new db();
    $aVaccinationDetails    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aVaccinationDetails;
} // GetPcaspVaccinationDetails()


//---------------------------------------------------------------------------
//- Name        :   GetPcaspVisaDetails                                     -
//- Descript    :   Visa Details aus DB lesen                               -
//- Args        :   (int)   $nPmscId        - Pmsc ID                       -
//-                 (int)   $nDsId          - Datensatz ID                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :    6.02.2014 - B. Fischer                                 -
//- change      :   19.08.2014 - B. Fischer                                 -
//-                     - $nPass zugefuegt                                  -
//---------------------------------------------------------------------------

function GetPcaspVisaDetails($nPmscId, $nDsId = 0, $nPass = 1)
{
    $sWhereAdd = "";                                                // Where Add string

    if ($nDsId > 0)                                                 // Datensatz mit ID lesen
        $sWhereAdd = "AND pv.ID = ". $nDsId ."";                    // WHERE erweitern

    $sSql = "   SELECT      pv.ID                                           AS  ID
                            , pv.PcaspID                                    AS  PcaspID
                            , pv.PmscID                                     AS  PmscID
                            , pv.VisaKey                                    AS  VisaKey
                            , pv.Visa                                       AS  Visa
                            , pv.VisaFileName                               AS  VisaFileName
                            , pv.VisaFileComment                            AS  VisaFileComment
                            , pv.VisaFileTyp                                AS  VisaFileTyp
                            , pv.VisaApproved                               AS  VisaApproved
                            , DATE_FORMAT(pv.VisaValidFrom, '%d.%m.%Y')     AS  VisaValidFrom
                            , DATE_FORMAT(pv.VisaUntil, '%d.%m.%Y')         AS  VisaUntil
                            , DATE_FORMAT(pv.VisaDateUpload, '%d.%m.%Y')    AS  VisaDateUpload

                FROM        PcaspVisa                                       AS pv
                WHERE       pv.PcaspID = ". $nPmscId ."
                            AND PASS = ". $nPass ."
                            AND pv.active = 1
                            ". $sWhereAdd ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aVisaDetails   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aVisaDetails;
} // GetPcaspVisaDetails()


//---------------------------------------------------------------------------
//- Name        :   GetPersonalContact                                      -
//- Descript    :   Personal Contact aus DB lesen                           -
//- Args        :   (string) $sRoleID       - Role ID                       -
//- Ret-Values  :   (array)  $aPersContact  - Array mit Personal Contact    -
//- created     :   25.03.2014 - B. Fischer                                 -
//- change      :   21.08.2014 - B. Fischer                                 -
//-                     - Support Info als FIX Eintrag eingebunden          -
//---------------------------------------------------------------------------

function GetPersonalContact($sRoleID)
{
    $nDefIdx = 1;

    $aPersContact = [];
    $aPersContact[$nDefIdx]['UserName'] = "OCTOPUS Help Desk";
    $aPersContact[$nDefIdx]['Phone']    = "Phone: +49 (0) 421 5907 321";
    $aPersContact[$nDefIdx]['Info1']    = "(available 24/7)";
    $aPersContact[$nDefIdx]['eMail']    = "E-mail: support@mrquality.de";
    $aPersContact[$nDefIdx]['Info2']    = "(answer within 24 h)";

    return $aPersContact;
} // GetPersonalContact()


//---------------------------------------------------------------------------
//- Name        :   GetPmscFromContractByContractId                         -
//- Descript    :   Ermittelt die PMSC ID anhand der Contract ID aus dem    -
//-                     Contract                                            -
//- Args        :   (int) $nContractRefId   - Contract Ref ID               -
//- Ret-Values  :   (int) $nPmscId          - PMSC ID                       -
//- created     :   26.02.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPmscFromContractByContractId($nContractRefId)
{
    $nPmscId = "";

    $sSql = "SELECT fk_pmsc FROM Contracts WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $nPmscId);
    unset($db);

    return $nPmscId;
} // GetPmscFromContractByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetPmscIdByContractId                                   -
//- Descript    :   PMSC ID aus Contractdaten auslesen                      -
//- Args        :   (int)    $nContractRefId        - Contract Ref ID       -
//- Ret-Values  :   (int)    $nPmscID               - PMSC ID               -
//- created     :   20.03.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPmscIdByContractId($nContractRefId)
{
    $nPmscID = 0;
    $sSql   = " SELECT fk_pmsc FROM Contracts WHERE ID=". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $nPmscID);
    unset($db);

    return $nPmscID;
} // GetPmscIdByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetPmscNameById                                         -
//- Descript    :   Ermittelt den PMSC Namen anhand der PMSC ID             -
//- Args        :   (int) $nPmscId          - Contract Ref ID               -
//- Ret-Values  :   (int) $sPmscName        - PMSC Name                     -
//- created     :   22.01.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPmscNameById($nPmscId)
{
    $sPmscName = "";

    $sSql = "SELECT Name FROM lov_clients WHERE Role = 'C' AND ID = ". $nPmscId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sPmscName);
    unset($db);

    return $sPmscName;
} // GetPmscNameById()


//---------------------------------------------------------------------------
//- Name        :   GetPmscOceanRegionByClientId                            -
//- Descript    :   Region Anhand der Reeder ID aus DB lesen                -
//- Args        :   (int)   $nPmscId    - PMSC ID                           -
//- Ret-Values  :   (array) $aSmReg     - Regionen Array                    -
//- created     :    9.09.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPmscOceanRegionByClientId($nPmscId)
{
    $sSql = "   SELECT      Westafrica
                            , IndianOcean
                FROM        lov_clients
                WHERE       ID = ". $nPmscId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aSmReg = $db->GetDBAssoc($sSql);
    unset($db);

    return $aSmReg;
} // GetPmscOceanRegionByClientId()


//---------------------------------------------------------------------------
//- Name        :   GetPmscPortDataByContractId                             -
//- Descript    :   PMSC Port Daten zum Contract aus DB lesen               -
//- Args        :   (int) $nContractId      - Contract ID                   -
//- Ret-Values  :   (array)  $aPmscPortData - PMSC Datenarray               -
//- created     :    5.12.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPmscPortDataByContractId($nContractId)
{
    $sSql = "   SELECT  *
                        , BoardingEta                               AS EmbarkationDateTime
                        , DATE_FORMAT(BoardingEta, '%d.%m.%Y')      AS  BoardingEta
                        , DATE_FORMAT(BoardingEta, '%H:%i')         AS  BoardingTime
                        , DATE_FORMAT(DropOffEta, '%d.%m.%Y')       AS  DropOffEta
                        , DATE_FORMAT(DropOffEta, '%H:%i')          AS  DropOffTime
                FROM    ContractBoardingDropoff
                WHERE   ContractRefID = ". $nContractId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aPmscPortData  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPmscPortData;
} // GetPmscPortDataByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetPositionByUserId                                     -
//- Descript    :   Position Anhand der User ID ermitteln                   -
//- Args        :   (int)    $nUserId       - User ID                       -
//- Ret-Values  :   (string) $sPosition     - Position                      -
//- created     :   27.01.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPositionByUserId($nUserId)
{
    $sPosition = "";
    $sSql = " SELECT position FROM lov_user WHERE USER_ID = ". $nUserId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sPosition);
    unset($db);

    return $sPosition;
} // GetPositionByUserId()


//---------------------------------------------------------------------------
//- Name        :   GetPricingDetails                                       -
//- Descript    :   Pricing Daten aus DB lesen                              -
//- Args        :   (int)   $nContractRefId     - Contract Ref ID           -
//-                 (int)   $nPricingId         - Pricing ID                -
//- Ret-Values  :   (array) $aPricingData       - Pricing Daten             -
//- created     :   29.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPricingDetails($nContractRefId, $nPricingId)
{
    $aPricingData = [];

    $sSql           = " SELECT * FROM ContractPricing WHERE ContractRefID = ". $nContractRefId ." AND ID = ". $nPricingId ." ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aPricingData   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPricingData;
} // GetPricingDetails()


//---------------------------------------------------------------------------
//- Name        :   GetQualiTypStamm                                        -
//- Descript    :   PCASP Qualification Zuordnung zu Stamm aus DB lesen     -
//- Args        :   (int)   $nPcaspId           - PCASP ID                  -
//-                 (int)   $nTypId             - Typ ID                    -
//- Ret-Values  :   (array) $aQualiTypStamm     - Typ array                 -
//- created     :   29.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetQualiTypStamm($nPcaspId, $nTypId)
{
    $nFlagAktiv = "";

    $sSql = "   SELECT      Aktiv
                            , Approved
                FROM        PcaspQualiTypStamm
                WHERE       PcaspID = ". $nPcaspId ."
                            AND QualiTypID = ". $nTypId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();
    $aQualiTypStamm = $db->GetDBAssoc($sSql);
    unset($db);

    return  $aQualiTypStamm;
} // GetQualiTypStamm()


//---------------------------------------------------------------------------
//-  Name       :  GetRandFilename                                          -
//-  Descript   :  Erzeugt eine zufaellige 3stellige Ziffer, welche         -
//-                     mit '_' hinter dem Dateinamen und vor der Datei-    -
//-                     erweiterung eingefuegt wird, um doppelte Dateinamen -
//-                     zu vermeiden.                                       -
//-  Args       :  (string)  $sFileName - Dateiname (original)              -
//-  Ret-Values :   (string)  $sFileName    - geaenderten Dateinamen        -
//-                             oder false, wenn ungueltiger Name           -
//-  created    :   7.12.2009 - B. Fischer                                  -
//-  change     :                                                           -
//---------------------------------------------------------------------------

function GetRandFilename($sFileName)
{
    if (($nPos = strrpos((string) $sFileName, '.')) != false)
    {
        $sFname = substr((string) $sFileName, 0, $nPos);
        $sFext  = substr((string) $sFileName, -4);
        $nZufall = random_int(1000, 9999);
        $sFileName = $sFname . '_' . $nZufall . $sFext;
        return $sFileName;
    }

    return false;
} // GetRandFilename()


//---------------------------------------------------------------------------
//-  Name       :  GetRegionById                                            -
//-  Descript   :  Region Namen Anhand der ID aus der DB lesen              -
//-  Args       :  (int)      $nRegionId        - Region ID                 -
//-  Ret-Values :   (string)  $sRegionName      - Name des Region           -
//-  created    :   16.01.2013 - B. Fischer                                 -
//-  change     :                                                           -
//---------------------------------------------------------------------------

function GetRegionById($nRegionId)
{
    $sRegionName = "";
    $sSql = " SELECT Name FROM lov_areas WHERE deleted IS NULL AND ID= ". $nRegionId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sRegionName);
    unset($db);

    return $sRegionName;
} // GetRegionById()


//---------------------------------------------------------------------------
//- Name        :   GetRoleByClientId                                       -
//- Descript    :   Ermitteln der Role anhand der Client ID                 -
//- Args        :   (int)    $nClientId     - Client ID                     -
//- Ret-Values  :   (string) $sRole         - Role                          -
//- created     :   27.11.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetRoleByClientId($nClientId)
{
    $sRole = "";
    $sSql   = " SELECT lc.role FROM lov_clients AS lc WHERE lc.ID=". $nClientId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sRole);
    unset($db);

    return $sRole;
} // GetRoleByClientId()


//---------------------------------------------------------------------------
//- Name        :   GetScnoByContractId                                     -
//- Descript    :   Ermitteln der Same Contract Nr der Contract Ref ID      -
//- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
//- Ret-Values  :   (int)    $nScNo             - Same Contract Nr          -
//- created     :   27.04.2017 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetScnoByContractId($nContractRefId)
{
    if ($nContractRefId == 0)
        return 0;

    $nScNo = "";
    $sSql = " SELECT SCNo FROM Contracts WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $nScNo);
    unset($db);

    return $nScNo;
} // GetScnoByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetSecTeamHoursDez                                      -
//- Descript    :   Stunden + Minuten in eine Dezimalzahl bringen           -
//- Args        :   (int) $nStd             - Stunden                       -
//-                 (int) $nMin             - Minuten                       -
//- Ret-Values  :   (int) $nSecTeamHoursDez - Std + Min als Dez. Zahl       -
//- created     :    6.06.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetSecTeamHoursDez($nStd, $nMin)
{
    $nDezStd = ($nMin / 60);
    $nSecTeamHoursDez = $nStd + $nDezStd;
    return $nSecTeamHoursDez;
} // GetSecTeamHours()


//---------------------------------------------------------------------------
//- Name        :   GetShipManagerFromContractByContractId                  -
//- Descript    :   Ermittelt die SM ID Anhand der Contract ID aus dem      -
//-                     Contract                                            -
//- Args        :   (int) $nContractRefId   - Contract Ref ID               -
//- Ret-Values  :   (int) $nSmId            - Ship Manager ID               -
//- created     :   23.09.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetShipManagerFromContractByContractId($nContractRefId)
{
    $nSmId = "";

    $sSql = "SELECT CompanyID FROM Contracts WHERE ID = ". $nContractRefId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $nSmId);
    unset($db);

    return $nSmId;
} // GetShipManagerFromContractByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetShipManagerOceanRegionBySmId                         -
//- Descript    :   Region Anhand der Reeder ID aus DB lesen                -
//- Args        :   (int)   $nReederId  - Reeder ID                         -
//- Ret-Values  :   (array) $aSmReg     - Regionen Array                    -
//- created     :   28.08.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetShipManagerOceanRegionBySmId($nReederId)
{
    $sSql = "   SELECT      Westafrica
                            , IndianOcean
                FROM        MRQ.lov_clients
                WHERE       ID = ". $nReederId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aSmReg = $db->GetDBAssoc($sSql);
    unset($db);

    return $aSmReg;
} // GetShipManagerOceanRegionBySmId()


//---------------------------------------------------------------------------
//-  Name       :  GetShipnameByContractId                                  -
//-  Descript   :   Schiffsnamen Anhand der Contract ID aus der DB lesen    -
//-  Args       :  (int)      $nContractRefId   - Contract Ref ID           -
//-  Ret-Values :(string)  $sVesselName     - Name des Schiffs              -
//-  created    :  16.01.2013 - B. Fischer                                  -
//-  change     :                                                         -
//---------------------------------------------------------------------------

function GetShipnameByContractId($nContractRefId)
{
    $sVesselName = "";

    $sSql = "   SELECT      VesselName
                FROM        Contracts
                WHERE       ID = ". $nContractRefId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSql, $sVesselName);
    unset($db);

    return $sVesselName;
} // GetShipnameByContractId()


//---------------------------------------------------------------------------
//- Name        :   GetTimeSheetData                                        -
//- Descript    :   Timesheets Daten aus DB lesen                           -
//- Args        :   (int)    $nContractRefId    - Contract Referenz ID      -
//- Ret-Values  :   (array)  $aTsData           - Array mit Timesheet Daten -
//- created     :   22.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetTimeSheetData($nContractRefId, $sTsKey = "")
{
    $sAddWhere = null;
    $aTsData = [];

    if ($sTsKey != "")
        $sAddWhere = " AND TsKey = ". $sTsKey ."";

    $sSql = "   SELECT      cts.*
                            , DATE_FORMAT(TsDateTimeGmt, '%d.%m.%Y')            AS  TsDateGmt
                            , DATE_FORMAT(TsDateTimeGmt, '%H:%i')               AS  TsTimeGmt
                            , DATE_FORMAT(TsDateTimeLocal, '%d.%m.%Y')          AS  TsDateLocal
                            , DATE_FORMAT(TsDateTimeLocal, '%H:%i')             AS  TsTimeLocal

                FROM        ContractTimeSheets                                  AS cts
                WHERE       ContractRefID = ". $nContractRefId ."
                ". $sAddWhere ."
                ORDER BY    TsKey
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aTsData    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aTsData;
} // GetTimeSheetData()


//---------------------------------------------------------------------------
//- Name        :   GetTermsByCompanyId                                     -
//- Descript    :   Ermitteln der Company Terms anhand der Company ID       -
//- Args        :   (int) $nCompanyId       - Company ID                    -
//-                 (int) $nTermNr          - Contract Button ID            -
//- Ret-Values  :   (array)  $aTerms        - Terms Datenarray              -
//- created     :   12.12.2012 - B. Fischer                                 -
//- change      :   13.11.2013 - B. Fischer                                 -
//-                     - ContractButtonID zugefuegt                        -
//-                     - ButtonText aus DB lesen                           -
//-                 16.01.2014 - B. Fischer                                 -
//-                     - Auswahl nur, wenn auch ActiveFrom gesetzt ist     -
//-                 10.07.2019 - B. Fischer                                 -
//-                     - Order neu gesetzt                                 -
//---------------------------------------------------------------------------

function GetTermsByCompanyId($nCompanyId, $nTermNr)
{
    $sAddLimit = "";
    $sButton = "";

    if ($nTermNr > 0)
    {
        $sAddLimit = "LIMIT 1";
        $sButton = "AND ct.ContractButtonID = ". $nTermNr ."";
    }

    $sSql = "   SELECT      ct.ID
                            , ct.filename
                            , ct.path
                            , ct.ButtonText                             AS  ButtonText
                            , ct.ContractButtonID                       AS  ButtonID
                            , DATE_FORMAT(ct.validfrom, '%d.%m.%Y')     AS  datefrom
                FROM        client_terms                                AS  ct
                LEFT JOIN   lov_clients                                 AS  lc  ON lc.ID = ct.fk_client
                WHERE       ct.fk_client = ". $nCompanyId ."
                            ". $sButton ."
                            AND ct.category = ". FILEKAT_TERMS ."
                            AND ct.approved IS NOT NULL
                            AND ct.validfrom <= CURRENT_TIMESTAMP
                            AND ct.ActiveFrom <= CURRENT_TIMESTAMP
                ORDER BY    ct.ContractButtonID
                ". $sAddLimit ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aTerms = $db->GetDBAssoc($sSql);
    unset($db);

    return $aTerms;
} // GetTermsByCompanyId()


//---------------------------------------------------------------------------
//- Name        :   GetTermsById                                            -
//- Descript    :   Ermitteln der Company Terms anhand der ID               -
//- Args        :   (int) $nTermId      - Term ID                           -
//- Ret-Values  :   (array)  $aTerms    - Terms Datenarray                  -
//- created     :   19.12.2012 - B. Fischer                                 -
//- change      :   13.11.2013 - B. Fischer                                 -
//-                     - ButtonText aus DB lesen                           -
//---------------------------------------------------------------------------

function GetTermsById($nTermId)
{
    $sSql = "   SELECT      ct.ID
                            , ct.filename
                            , ct.path
                            , ct.ButtonText                             AS  ButtonText
                            , DATE_FORMAT(ct.validfrom, '%d.%m.%Y')     AS  datefrom
                FROM        client_terms                                AS  ct
                WHERE       ct.ID = ". $nTermId ."
                ORDER BY    ct.ID DESC
                LIMIT       1
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aTerms = $db->GetDBAssoc($sSql);
    unset($db);

    return $aTerms;
} // GetTermsById()


//---------------------------------------------------------------------------
//- Name        :   GetUniqueFile                                           -
//- Descript    :   Erzeugt einen eindeutigen Dateinamen in dem             -
//-                 uebergebenen Verzeichnis.                               -
//-                 Der uebergeben Filename wird als ID benutzt und um      -
//-                 eine 3 stellige zufallsziffer erweitert.                -
//-                                                                         -
//- Beispiel    :   $sFile = GetUniqueFile("tmp/", "abc.pdf"                -
//-                 Ergebnis: tmp/abc_365.pdf                               -
//-                                                                         -
//- Args        :   (string)  $sPath        - Verzeichnis                   -
//-                 (string)  $sFileName    - Dateiname (original)          -
//- Ret-Value   :   (string)  $sFile        - Eindeutiger Name incl. Pfad   -
//- created     :   24.08.2010 - B. Fischer                                 -
//- Changes     :                                                           -
//---------------------------------------------------------------------------

function GetUniqueFile($sPath, $sFilename)
{
    $sFile = null;
    do
    {
        $sFilename = GetRandFilename($sFilename);
        if ($sFilename == false)
            break;
        $sFile = $sPath.$sFilename;
    }
    while (file_exists($sFile) == true);

    return $sFile;
} // GetUniqueFile()


//---------------------------------------------------------------------------
//- Name        :   GetUserDetailsByUserId                                  -
//- Descript    :   Auslesen der User Details aus der DB                    -
//- Args        :   (int)    $nId           - User ID                       -
//- Ret-Values  :   (array)  $aUserDetails  - Array mit Benutzerdaten       -
//- created     :   23.04.2012 - B. Fischer                                 -
//- change      :    9.12.2015 - B. Fischer                                 -
//-                     - UserName + User_ID zugefuegt                      -
//---------------------------------------------------------------------------

function GetUserDetailsByUserId($nId)
{
    $aUserDetails   = [];                          // User Array
    $sSql = " SELECT        lu.User_ID          AS  UserID
                            , lu.LoginName      AS  name
                            , lu.UserName       AS  UserName
                            , lu.position
                            , lu.fk_company
                            , lu.eMail          AS  eMail
                            , lu.Phone
                            , lu.Status
                            , lu.SubAdmin
                            , lu.fk_parent
                            , lc.name           AS  company
                            , lc.role           AS  role
                            , lc.LfdNr          AS  ClientLfdNr
                FROM        lov_user            AS  lu
                LEFT JOIN   lov_clients         AS  lc  ON lc.ID = lu.fk_company
                WHERE       lu.User_ID = ". $nId ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db             = new db();
    $aUserDetails   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aUserDetails;
} // GetUserDetailsByUserId()


//---------------------------------------------------------------------------
//- Name        :   GetUserLoginNameById                                    -
//- Descript    :   Ermitteln des User Login Namen aufgrund der UserId      -
//- Args        :   (int)    $nId       - User ID                           -
//- Ret-Values  :   (string) $sName     - User Name                         -
//- created     :   13.04.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetUserLoginNameById($nId)
{
    $sName = "";                                // Username
    $sSql = "SELECT LoginName FROM lov_user WHERE User_ID=". $nId .";";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sName);
    unset($db);

    return $sName;
} // GetUserLoginNameById()


//---------------------------------------------------------------------------
//- Name        :   GetUserNameById                                         -
//- Descript    :   Ermitteln des Usernamen aufgrund der UserId             -
//- Args        :   (int)    $nId       - User ID                           -
//- Ret-Values  :   (string) $sName     - User Name                         -
//- created     :   13.04.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetUserNameById($nId)
{
    $sName = "";                                // Username
    $sSql = "SELECT UserName FROM lov_user WHERE User_ID=". $nId .";";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sName);
    unset($db);

    return $sName;
} // GetUserNameById()


//---------------------------------------------------------------------------
//- Name        :   GetUserRoleByUserId                                     -
//- Descript    :   Auslesen der User Role aus der DB                       -
//- Args        :   (int)    $nId           - User ID                       -
//- Ret-Values  :   (string)    - User role A, B or C or ''                 -
//- created     :   23.04.2012 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetUserRoleByUserId($nId)
{
    $aUserData      = GetUserDetailsByUserId($nId); // Userdaten in Array ablegen
    $sRoleID        = $aUserData[1]['role'];

    return $sRoleID;
} // GetUserRoleByUserId()


//---------------------------------------------------------------------------
//- Name        :   GetWeaponSN                                             -
//- Descript    :   Weapon Serial No aus DB lesen                           -
//- Args        :   (int)   $nId            - Datensatz ID                  -
//- Ret-Values  :   (array) $aWeaponSN      - Weapon Serial No              -
//- created     :   18.10.2017 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetWeaponSN($nId = 0)
{
    $sWhere = $nId > 0 ? " WHERE ID = ". $nId ." " : "";

    $sSql = "   SELECT      SerialNo
                FROM        Weapons
                ". $sWhere ."
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();
    $aWeaponSN  = $db->GetDBAssoc($sSql);
    unset($db);

    return $aWeaponSN;
} // GetWeaponSN()


//---------------------------------------------------------------------------
//- Name        :   GetWerbungByRole                                        -
//- Descript    :   Gibt Werbung fuer die Role                              -
//- Args        :   (int)   $sRole          - Role                          -
//- Ret-Values  :   (int)   $nAnzWerbung    - Anzahl Werbebanner            -
//- created     :    9.02.2016 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetWerbungByRole($sRole)
{
    $sSql = "   SELECT  *
                FROM    Werbung
                WHERE   Role = '". $sRole ."'
                        AND Aktiv = 1
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();
    $aWerbung   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aWerbung;
} // GetWerbungByRole()


//---------------------------------------------------------------------------
//- Name        :   HtmlBody                                                -
//- Descript    :   HTML Body erzeugen                                      -
//- Args        :   (array)  $aBerechtigung - Berechtigungsarray            -
//-                 (int)    $nBerID        - Berechtigungs ID              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sName         - Name der HTML Page/Funktion...-
//-                 (string) $sTitle        - HTML Seitentitel              -
//-                 (bool)   $sMode         - Bearbeitungsmodus             -
//-                 (string) $sOriginalFile - Original Dateiname            -
//-                 (string) $sHelpFile     - Hilfetext Dateiname           -
//-                 (string) $sMsg          - Message (optional)            -
//-                 (string) $sBodyFunction - Funktion, mit BODY aufgerufen -
//-                 (string) $nWert         - Wert fuer JS Funktion         -
//- Ret-Values  :   keine (void)                                            -
//- created     :    1.07.2009 - B. Fischer                                 -
//- change      :   17.12.2012 - B. Fischer                                 -
//-                     - case PmscRemarks zugefuegt                        -
//-                  8.01.2013 - B. Fischer                                 -
//-                     - case ContractTerms zugefuegt                      -
//-                 16.01.2013 - B. Fischer                                 -
//-                     - case PmscRemarks  wertet $sWert aus               -
//-                 17.01.2013 - B. Fischer                                 -
//-                     - $nTableWidth zugefuegt                            -
//-                 26.04.2013 - B. Fischer                                 -
//-                     - case ContractDetailsMail  zugefuegt               -
//-                     - case ContractDetailsMailHistory  zugefuegt        -
//-                     - case ContractDetailsSendMail  zugefuegt           -
//-                 22.05.2013 - B. Fischer                                 -
//-                     - case FrameContracts       zugefuegt               -
//-                 31.05.2013 - B. Fischer                                 -
//-                     - Parameter $aTmpArg zugefuegt                      -
//-                 10.07.2013 - B. Fischer                                 -
//-                     - case ContractLastAction       zugefuegt           -
//-                 19.07.2013 - B. Fischer                                 -
//-                     - case ContractShowAccess       zugefuegt           -
//-                 26.07.2013 - B. Fischer                                 -
//-                     - case ShowTimezone             zugefuegt           -
//-                 21.08.2013 - B. Fischer                                 -
//-                     - case MRQ_Stamm                zugefuegt           -
//-                  9.09.2013 - B. Fischer                                 -
//-                     - case BorderSo                 zugefuegt           -
//-                 12.09.2013 - B. Fischer                                 -
//-                     - case BalanceOnAcount          zugefuegt           -
//-                  2.10.2013 - B. Fischer                                 -
//-                     - Separate Helpfiles je Role                        -
//-                 21.10.2013 - B. Fischer                                 -
//-                     - case ContractTimeSheet        zugefuegt           -
//-                 29.10.2013 - B. Fischer                                 -
//-                     - Print Button in ContractTimeSheet eingebunden     -
//-                 14.11.2013 - B. Fischer                                 -
//-                     - case ContractPrint            zugefuegt           -
//-                 12.12.2013 - B. Fischer                                 -
//-                     - case ClientFlagstateReg       zugefuegt           -
//-                 18.12.2013 - B. Fischer                                 -
//-                     - case MrqToDo                  zugefuegt           -
//-                 13.02.2014 - B. Fischer                                 -
//-                     - close in case BorderoSo eingebunden               -
//-                     - case PuIDetails               zugefuegt           -
//-                 20.02.2014 - B. Fischer                                 -
//-                     - Nur Reeder darf im PuIClub New ausfuehren         -
//-                     - Upload in PuIDetails zugefuegt                    -
//-                 13.03.2014 - B. Fischer                                 -
//-                     - case PuIDetails Ruecksprung zu StatusReport eingeb-
//-                     - case PcaspMdQuali zugefuegt                       -
//-                 25.03.2014 - B. Fischer                                 -
//-                     - GetPersonalContact()  eingebunden                 -
//-                 26.03.2014 - B. Fischer                                 -
//-                     - ReederPmsc()                  zugefuegt           -
//-                  1.04.2014 - B. Fischer                                 -
//-                     - case "ContractPostReports" Edit/Save zugefuegt    -
//-                 11.04.2014 - B. Fischer                                 -
//-                     - Button 'Admin Set Help' eingebunden               -
//-                     - IsAdmHelpButtonEntitled() eingebunden             -
//-                 28.04.2014 - B. Fischer                                 -
//-                     - ClientDetails New Button deaktiviert              -
//-                     - ClientTerms() geaendert (Back to Report)          -
//-                  7.05.2014 - B. Fischer                                 -
//-                     - case "LogisticPorts" zugefuegt                    -
//-                  8.05.2014 - B. Fischer                                 -
//-                     - case "LogisticOffer" zugefuegt                    -
//-                  9.05.2014 - B. Fischer                                 -
//-                     - case "LogisticServices" zugefuegt                 -
//-                 15.05.2014 - B. Fischer                                 -
//-                     - case "AdmStartSystem" zugefuegt                   -
//-                 16.05.2014 - B. Fischer                                 -
//-                     - PersonalContact Anfrage geaendert                 -
//-                 19.05.2014 - B. Fischer                                 -
//-                     - case "PersContactReqInfo" zugefuegt               -
//-                 27.05.2014 - B. Fischer                                 -
//-                     - case "PmscShareOfCommission" zugefuegt            -
//-                 13.06.2014 - B. Fischer                                 -
//-                     - im BorderSo $aTmpArg['NoBalance'] eingebunden     -
//-                  3.09.2014 - B. Fischer                                 -
//-                     - case "ImportantContacts" zugefuegt                -
//-                 22.09.2014 - B. Fischer                                 -
//-                     - Mail Button in case "MissionFolder" zugefuegt     -
//-                 23.09.2014 - B. Fischer                                 -
//-                     - case "DlBlankForm" zugefuegt                      -
//-                 20.10.2014 - B. Fischer                                 -
//-                     - $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt         -
//-                 21.10.2014 - B. Fischer                                 -
//-                     - case FinalInvoiceAdd() zugefuegt                  -
//-                  5.11.2014 - B. Fischer                                 -
//-                     - FinalInvoiceLocked in FinalInvoiceAdd eingebunden -
//-                 17.12.2014 - B. Fischer                                 -
//-                     - case TextTemplates zugefuegt                      -
//-                 30.01.2015 - B. Fischer                                 -
//-                     - case RegistManage zugefuegt                       -
//-                 11.06.2015 - B. Fischer                                 -
//-                     - case BiannualReports + WeeklyReports zugefuegt    -
//-                  7.07.2015 - B. Fischer                                 -
//-                     - case EditEmailAlerts zugefuegt                    -
//-                 18.08.2015 - B. Fischer                                 -
//-                     - case Reminder zugefuegt                           -
//-                  6.11.2015 - B. Fischer                                 -
//-                     - case GenRemark2Contract zugefuegt                 -
//-                 14.01.2016 - B. Fischer                                 -
//-                     - Statistik in Benutzerdaten Protokoll eingebunden  -
//-                 25.04.2017 - B. Fischer                                 -
//-                     - _SESSION['TmpShow'] in MissionFolder eingebunden  -
//-                  2.05.2017 - B. Fischer                                 -
//-                     - case PuIClub geaendert (MRQ darf neue anlegen)    -
//-                 11.10.2017 - B. Fischer                                 -
//-                     - case Weapons zugefuegt                            -
//-                 16.11.2017 - B. Fischer                                 -
//-                     - case PersContInfo zugefuegt                       -
//-                 23.11.2017 - B. Fischer                                 -
//-                     - case ContractGuardconB3 zugefuegt                 -
//-                  8.01.2018 - B. Fischer                                 -
//-                     - case AdmHtmlTxtEd zugefuegt                       -
//-                 10.01.2018 - B. Fischer                                 -
//-                     - case MrqNews zugefuegt                            -
//-                  8.05.2018 - B. Fischer                                 -
//-                     - case PmscVetting zugefuegt                        -
//-                  9.04.2019 - B. Fischer                                 -
//-                     - case MfPcaspDoku zugefuegt                        -
//-                  3.07.2019 - B. Fischer                                 -
//-                     - case MissionFolder  Westafrica eingebunden        -
//-                  9.09.2019 - B. Fischer                                 -
//-                     - PmscShareOfCommission()  WaRegion eingebunden     -
//-                  5.03.2020 - B. Fischer                                 -
//-                     - ContractPricingUpload() unter ContractPricing     -
//-                 25.03.2020 - B. Fischer                                 -
//-                     - case "CoronaNews" zugefuegt                       -
//---------------------------------------------------------------------------

function HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sBodyFunction = "", $sWert = "", $sMenu = "", $sPosition = "", $sAddWert = "", $sBodyJSFileName = "", $nTableWidth = 0, $aTmpArg = [], $nAnzTabs = 1)
{
    global $sBgColor;
    global $sBgColor2;
    global $bMrqHelp;
    global $bPmscHelp;
    global $bSmHelp;
    $nDefIdx = 1;

    $aUserData  = GetUserDetailsByUserId($_SESSION['UID']);         // Userdaten in Array ablegen
    $sRoleID    = $aUserData[$nDefIdx]['role'];                     // Role ID merken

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
        echo "  <script type=text/javascript src=jscript/". $sBodyJSFileName .".js></script>\n";

    $sName == "ChPw" ? $sFormAdd = "autocomplete='off'" : $sFormAdd = "";

    echo "      <form id='data' name='data' method='post' action='". $sOriginalFile ."' ". $sFormAdd .">\n";

    if ($sName != "Menu")
    {
        $sTableWidth = $nTableWidth > 0 ? "style='width:". $nTableWidth ."%'" : $sTableWidth = "";
        echo "<TABLE id='bodytable' class='ohne_rahmen' ". $sTableWidth .">\n";
        HtmlEmptyTabColums($nAnzTabs, "", "border:2px;");           // Spalten formatieren
        HtmlTrOpen();                                               // TR Oeffnen
        echo "<TD colspan='". $nAnzTabs ."' class='ohne_rahmen'>&nbsp;\n";
    }

    switch ($sName)
    {
        case "Menu":
            break;

        case "AdmGuardconP1Change":
            echo "<input type='button' value='Back' class='button' onclick=\"return Perform('AdmTools.php', '". $nMenuID ."', 'Back');\">\n";
            break;

        case "AdmHtmlTxtEd":
            echo "<input type='button' value='Back' class='button' onclick=\"return Hte_Perform('AdmTools.php', '". $nMenuID ."', 'Back');\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sMode != 'Edit' &&
                    $sMode != 'New' &&
                    $aTmpArg['HtmlKat'] > 0)
                {
                    echo "<input type='button' value='New' class='button' onclick=\"return Hte_Perform('". $sOriginalFile ."', '". $nMenuID ."', 'New', '". $aTmpArg['HtmlKat'] ."');\">\n";
                }

                if (($sMode == "Edit") || ($sMode == "New"))
                {
                    echo "<input class='button' type='button' value='Cancel' onclick=\"return Hte_Perform('". $sOriginalFile ."', '". $nMenuID ."', 'Cancel', '". $aTmpArg['HtmlKat'] ."');\">\n";
                    echo "<input class='button' type='button' value='Save'   onclick=\"return Hte_Perform('". $sOriginalFile ."', '". $nMenuID ."', 'Save', '". $aTmpArg['HtmlKat'] ."', '". $aTmpArg['Dsnr'] ."');\">\n";
                }
            }

            break;

        case "AdmStartSystem":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='login.php'\">\n";

            if (($aTmpArg['system_activ'] == 0) &&
                ($aTmpArg['SysMsg'] == ""))
                echo "<input type='button' value='System oeffnen' class='button' onclick='document.data.action=\"". $sOriginalFile ."?aSS=1\";document.data.submit();'>\n";
            break;

        case "areas":
            if ($sMode == "edit" || $sMode == "insert")
                break;

            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
            if ($aBerechtigung[$nBerID]['RW'] == 1)
                echo "<input type='button' value='New' class='button' onclick=\"javascript:data_doit('insert', 'wonder', '". $sMenu ."');\">\n";
            break;

        case "BalanceOnAcount":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='BorderoSo.php?B=". $nMenuID ."'\">\n";
            break;

        case "BiannualReports":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php?B=". $nMenuID ."'\">\n";

            if (($aBerechtigung[$nBerID]['RW'] == 1) &&
                ($sMode != "edit"))
            {
                echo "<input class='button' type='button' value='Add new Report' onclick=\"funOpenUpload('". $nMenuID ."', 'BIANNUAL_REPORT', 0, '". $sOriginalFile ."');\">\n";
            }
            break;

        case "BorderoSo":
            if ($aTmpArg['bk'] == 1)
                echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
            else
                echo "<input type='button' value='Close' class='button' onclick=\"return funBorderoSo('close');\">\n";

            if (($aBerechtigung[$nBerID]['RW'] == 1) &&
                ($aTmpArg['ContractSel'] == 0) &&
                ($aTmpArg['ClientId'] >= 0) &&
                ($sRoleID == CLIENT_MRQ))
                echo "<input class='button' type='button' value='Save'   onclick=\"return funBorderoSo('save', '&bk=". $aTmpArg['bk'] ."');\">\n";

            if ($aTmpArg['NoBalance'] == 0)
                echo "<input type='button' value='Balance on Account' class='button' onclick=\"location.href='BalanceOnAccount.php?B=". $nMenuID ."'\">\n";
            break;

        case "ClientDetails":
            if ($sMode != 'edit' && $sMode != 'insert')
                echo "<input class='button' type='button' value='Close' onclick='return funClientDetails(\"close\");'>\n";

            if ($sMode == "edit")
            {
                echo "<input class='button' type='button' value='Cancel' onclick='return funClientDetails(\"cancel\");'>\n";
                echo "<input class='button' type='button' value='Save'   onclick='return funClientDetails(\"save\");'>\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sWert > 0)
                    echo "<input class='button' type='button' value='Edit'   onclick='return funClientDetails(\"edit\");'>\n";
            }
            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
            break;

        case "Charterer":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
                echo "<input class='button' type='button' value='New'   onclick=\"return perform('". $aTmpArg['key'] ."', '". $aTmpArg['ReederId'] ."', 'new');\">\n";
            break;

        case "ClientFlagstateReg":
            if ($sMode != 'edit' && $sMode != 'new')
                echo "<input class='button' type='button' value='Close' onclick='return funClientFlagstateDetails(\"close\");'>\n";

            if (($sMode == "edit") || ($sMode == "new"))
            {
                echo "<input class='button' type='button' value='Cancel' onclick='return funClientFlagstateDetails(\"cancel\");'>\n";
                echo "<input class='button' type='button' value='Save'   onclick='return funClientFlagstateDetails(\"save\");'>\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sWert > 0)
                    echo "<input class='button' type='button' value='Edit'  onclick='return funClientFlagstateDetails(\"edit\");'>\n";

                if ($aTmpArg['nValidfilter'] != "2")
                    echo "<input class='button' type='button' value='New'   onclick='return funClientFlagstateDetails(\"new\");'>\n";
            }
            break;

        case "ClientTerms":
            if ($sMode != 'edit' && $sMode != 'insert')
            {
                if ($sMenu == 'close')
                    echo "<input type='button' value='Close' class='button' onclick=\"return funClientTerms('close');\">\n";
                else
                {
                    if ($aTmpArg['Back2Report'] == 1)
                        echo "<input type='button' value='Close' class='button' onclick=\"return funClientTerms('close');\">\n";
                    else
                        echo "<input type='button' value='Back' class='button' onclick=\"return funClientTerms('back');\">\n";
                }

                if (($aBerechtigung[$nBerID]['RW'] == 1) && ($aTmpArg['NewTerm'] == true))
                    echo "<input class='button' type='button' value='Add new terms' onclick=\"return funClientTerms('new');\">\n";
            }
            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
            break;

        case "ContractDetailsMail":
            if ($sWert > 0)
            {
                echo "<input class='button' type='button' value='Back'          onclick=\"location.href='ContractDetailsMail.php?B=". $nMenuID ."'\">\n";
                echo "<input class='button' type='button' value='Preview'       onclick=\"PreviewContractDetails('". $nMenuID ."', '". $sWert ."');\">\n";
                echo "<input class='button' type='button' value='Mail'          onclick=\"ContractDetailsSendMail('". $nMenuID ."', '". $sWert ."');\">\n";
                echo "<input class='button' type='button' value='Mail History'  onclick=\"CdmMailHistory('". $nMenuID ."', '". $sWert ."');\">\n";
            }
            else
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";
            break;

        case "ContractDetailsMailHistory":
            echo "<input class='button' type='button' value='Close' onclick=\"UnloadContractDetailsSendMail();\">\n";
            break;

        case "ContractDetailsSendMail":
            echo "<input class='button' type='button' value='Close' onclick=\"UnloadContractDetailsSendMail();\">\n";
            echo "<input class='button' type='button' value='Send'  onclick=\"SendContractDetailsMail('". $nMenuID ."', '". $sWert ."');\">\n";
            break;

        case "ContractGuardconB3":
            echo "<input type='button' class='button' value='Close'  onclick=\"PerformContractGuardcon('Close',  '". $nMenuID ."', '". $aTmpArg['ReederId'] ."', '". $sWert ."', '". $aTmpArg['Save'] ."', '". $aTmpArg['Direkt'] ."');\">\n";
            echo "<input type='button' class='button' value='Cancel' onclick=\"PerformContractGuardcon('Cancel', '". $nMenuID ."', '". $aTmpArg['ReederId'] ."', '". $sWert ."');\">\n";
            echo "<input type='button' class='button' value='Save'   onclick=\"PerformContractGuardcon('Save',   '". $nMenuID ."', '". $aTmpArg['ReederId'] ."', '". $sWert ."');\">\n";
            break;

        case "ContractLastAction":
            echo "<input type='button' class='button' value='Close' onclick=\"return LastActionClose('". $aTmpArg['Back2Report'] ."', '". $aTmpArg['OldList'] ."');\">\n";
            break;

        case "ContractPmsc":
            echo "<input type='button' class='button' value='Close' onclick=\"return ContractPmscClose();\">\n";
            break;

        case "ContractPostReports":
            echo "<input type='button' class='button' value='Close' onclick=\"return ContractPostReportsClose();\">\n";

            if (($sRoleID == CLIENT_REEDER) ||
                ($sRoleID == CLIENT_PMSC))
            {
                if ($aBerechtigung[$nBerID]['RW'] == 1)
                {
                    if (($sMode != "edit") &&
                        (($aTmpArg['nList'] != COMPLETED_CONTRACTS)))
                        echo "<input type='button' class='button' value='Edit' onclick=\"javascript:ContractPostReportsEdit();\">\n";
                    elseif ($sMode == "edit")
                        echo "<input type='button' class='button' value='Save' onclick=\"javascript:ContractPostReportsSave();\">\n";
                }
            }
            break;

        case "ContractPricing":
            echo "<input type='button' class='button' value='Close' onclick=\"return ContractPricingUnload('". $aTmpArg['Back2Report'] ."');\">\n";
            echo "<input type='button' class='button' value='Print' onclick=\"return ContractPricingPrint('". $nMenuID ."', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['pi'] ."', '". $aTmpArg['Role'] ."', '". $aTmpArg['li'] ."');\">\n";

            if (($sWert == CLIENT_PMSC) &&
                ($aTmpArg['li'] != CONCLUDED_CONTRACTS) || ($aTmpArg['bTs'] == true))
            {
                if ($sMode == "edit")
                    echo "<input type='button' class='button' value='Save' onclick=\"javascript:ContractPricingSave('". $nMenuID ."', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['pi'] ."', '". $aTmpArg['Role'] ."', '". $aTmpArg['li'] ."', '". $aTmpArg['bTs'] ."');\">\n";
                else
                    echo "<input type='button' class='button' value='Edit' onclick=\"javascript:ContractPricingEdit('". $nMenuID ."', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['pi'] ."', '". $aTmpArg['Role'] ."', '". $aTmpArg['li'] ."');\">\n";

                if ($aTmpArg['PricingId'] > 0)
                    echo "<input type='button' class='button' value='Upload Document' onclick=\"javascript:ContractPricingUpload('". $nMenuID ."', '". $aTmpArg['PricingId'] ."', 'PROPOSE_ADD', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['li'] ."', '". $aTmpArg['pi'] ."', '". $aTmpArg['Role'] ."', '". $sOriginalFile ."');\">\n";
            }
            break;

        case "ContractPrint":
            echo "<input type='button' class='button' value='Close' onclick=\"return ContractPrintClose();\">\n";
            break;

        case "ContractShowAccess":
            echo "<input type='button' class='button' value='Close' onclick=\"return ContractShowAccessClose();\">\n";
            break;

        case "ContractTerms":
            echo "<input type='button' class='button' value='Close' onclick=\"return ContractTermsUnload();\">\n";
            echo "<input type='button' class='button' value='Save'  onclick=\"javascript:ContractTermsSave();\">\n";
            break;

        case "CoronaNews":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php?B=". $nMenuID ."'\">\n";

            if (($aBerechtigung[$nBerID]['RW'] == 1) &&
                    ($sMode != "edit"))
            {
                echo "<input class='button' type='button' value='Add new Corona News' onclick=\"funOpenUpload('". $nMenuID ."', 'CORONA_NEWS', 0, '". $sOriginalFile ."');\">\n";
            }
            break;

        case 'countries':
            if ($sMode == "edit" || $sMode == "insert")
                break;

            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
            break;

        case "DlBlankForm":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

            if (($aBerechtigung[$nBerID]['RW'] == 1) ||
                ($sRoleID == CLIENT_MRQ))
                echo "<input type='button' value='Upload new file' class='button' onclick=\"javascript:BlankFormUpload('". $nMenuID ."', '". $sOriginalFile ."');\">\n";
            break;

        case "EditEmailAlerts":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='AdmTools.php?B=". $nMenuID ."'\">\n";
            break;

        case "FinalInvoiceAdd":
            echo "<input type='button' class='button' value='Close' onclick=\"return FinalInvoiceAddUnload('". $aTmpArg['Back2Report'] ."', '". $aTmpArg['NotApprInv'] ."');\">\n";

            if (($sRoleID == CLIENT_PMSC) ||                        // PMSC
                ($sRoleID == CLIENT_MRQ))                           //  + MRQ darf editieren
            {
                if ($aTmpArg['FinalInvoiceLocked'] == 0)
                {
                    if ($sMode == "edit")
                        echo "<input type='button' class='button' value='Save' onclick=\"javascript:FinalInvoiceAddSave('". $nMenuID ."', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['li'] ."', '". $aTmpArg['NotApprInv'] ."', '". $aTmpArg['FinalInvoiceId'] ."','". $aTmpArg['InvAdd'] ."');\">\n";
                    else
                        echo "<input type='button' class='button' value='Edit' onclick=\"javascript:FinalInvoiceAddEdit('". $nMenuID ."', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['li'] ."', '". $aTmpArg['NotApprInv'] ."', '". $aTmpArg['FinalInvoiceId'] ."','". $aTmpArg['InvAdd'] ."');\">\n";

                    echo "<input type='button' class='button' value='Lock Final Invoice' onclick=\"javascript:FinalInvoiceAddLock('". $nMenuID ."', '". $aTmpArg['ContractRefId'] ."', '". $aTmpArg['li'] ."', '1', '". $aTmpArg['FinalInvoiceId'] ."', '". $aTmpArg['NotApprInv'] ."');\">\n";
                }
            }
            break;

        case "FrameContracts":
            echo "<input type='button' class='button' value='Close' onclick=\"return FrameContractsUnload();\">\n";
            break;

        case "GenRemark2Contract":
            echo "<input type='button' class='button' value='Close' onclick=\"return GenRemarkClose();\">\n";
            echo "<input type='button' class='button' value='Save' onclick=\"return GenRemarkSave('". $nMenuID ."', '". $aTmpArg['SCNo'] ."');\">\n";
            break;

        case "ImportantContacts":
            if ($aTmpArg['bk'] > 0)
                echo "<input type='button' value='Back' class='button' onclick='document.data.action=\"". $sOriginalFile ."?B=". $nMenuID ."&Reg=". $aTmpArg['Reg'] ."\";document.data.submit();'>\n";
            else
                echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if (($sMode == "edit") ||
                    ($sMode == "na"))
                    echo "<input type='button' value='Save' class='button' onclick=\"ICPerform('". $nMenuID ."', 'save', '". $aTmpArg['Reg'] ."', '". $sWert."', '". $aTmpArg['bk'] ."', '". $aTmpArg['p'] ."');\">\n";
                else
                    echo "<input type='button' value='Add new adress' class='button' onclick=\"ICPerform('". $nMenuID ."', 'na', '". $aTmpArg['Reg'] ."', '0', '". $aTmpArg['bk'] ."', '". $aTmpArg['p'] ."');\">\n";
            }
            break;

        case "LogisticOffer":
        case "LogisticPorts":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

            if ($sMode == "new")
            {
                echo "<input class='button' type='button' value='Cancel' onclick=\"return perform('cancel', 0);\">\n";
                echo "<input class='button' type='button' value='Save'   onclick=\"return perform('save', 0);\">\n";
            }
            elseif (($aBerechtigung[$nBerID]['RW'] == 1) &&
                    ($sMode != "edit"))
            {
                echo "<input class='button' type='button' value='New'    onclick=\"return perform('new', 0);\">\n";
            }
            break;

        case "LogisticServices":
            if ($aTmpArg['key'] > 0)
            {
                echo "<input type='button' value='Back' class='button' onclick='document.data.action=\"". $sOriginalFile ."?B=". $nMenuID ."&Ve=". $aTmpArg['VendorId'] ."&Po=". $aTmpArg['PortId'] ."\";document.data.submit();'>\n";

                if ($sMode == 'edit')
                    echo "<input class='button' type='button' value='Save' onclick=\"return LsPerform('". $sOriginalFile ."', '". $nMenuID ."', 'save', '". $aTmpArg['VendorId'] ."', '". $aTmpArg['PortId'] ."', '". $aTmpArg['key'] ."');\">\n";
            }
            else
            {
                echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

                if ($sMode == 'new')
                {
                    echo "<input class='button' type='button' value='Cancel' onclick=\"return LsPerform('". $sOriginalFile ."', '". $nMenuID ."', 'cancel', '". $aTmpArg['VendorId'] ."', '". $aTmpArg['PortId'] ."', '". $aTmpArg['key'] ."');\">\n";
                    echo "<input class='button' type='button' value='Save'   onclick=\"return LsPerform('". $sOriginalFile ."', '". $nMenuID ."', 'save',   '". $aTmpArg['VendorId'] ."', '". $aTmpArg['PortId'] ."', '". $aTmpArg['key'] ."');\">\n";
                }
            }
            break;

        case "ManageGeneralTerms":
            if ($sMode != 'edit' && $sMode != 'insert')
            {
                if ($sMenu == 'close')
                    echo "<input type='button' value='Close' class='button' onclick=\"return funManageUploadTerms('close');\">\n";
                else
                    echo "<input type='button' value='Back' class='button' onclick=\"return funManageUploadTerms('back');\">\n";

                if ($aBerechtigung[$nBerID]['RW'] == 1)
                    echo "<input class='button' type='button' value='Add new terms' onclick=\"return funManageUploadTerms('new');\">\n";
            }
            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
            break;

        case "MenuAuthManagement":
            echo "  <input class='button' type='button' value='Back' onclick=\"location.href='UserVerwaltung.php?B=". $nMenuID ."'\">\n";
            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                echo "  <input class='button' type='button' value='Cancel'  onclick=\"javascript:new_save_doit('cancel', 'wonder', '". $sMenu ."');\">\n";
                echo "  <input class='button' type='button' value='Save'    onclick=\"javascript:new_save_doit('save', 'wonder', '". $sMenu ."');\">\n";
            }
            break;

        case "MenuPosManagement":
            if ($sWert == "usr")
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='UserVerwaltung.php?B=". $nMenuID ."&bk=usr'\">\n";
            else
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='lov_ProgConfig.php?B=". $nMenuID ."'\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                echo "<input class='button' type='button' value='New'     onclick=\"javascript:new_save_doit('insert', 'wonder', '". $sMenu ."');\">\n";
                echo "<input class='button' type='button' value='Cancel'  onclick=\"javascript:new_save_doit('cancel', 'wonder', '". $sMenu ."');\">\n";
                echo "<input class='button' type='button' value='Save'    onclick=\"javascript:new_save_doit('save', 'wonder', '". $sMenu ."');\">\n";
            }
            break;

        case "MenuSettings":
            echo "<input class='button' type='button' value='Close' onclick='return funMenuSettingClose();'>\n";
            echo "<input class='button' type='button' value='Save'  onclick='SaveAndCloseMenuSettings();'>\n";
            break;

        case "MfPcaspDoku":
            echo "<input type='button' value='Close' class='button' onclick=\"window.close();\">\n";
            echo "<input class='button' type='button' value='Save'  onclick=\"javascript:SaveMfPcaspDoku('". $nMenuID ."', '". $aTmpArg['nContractRefId'] ."', '". $aTmpArg['nList'] ."');\">\n";
            break;

        case "MissionFolder":
            echo "<input class='button' type='button' value='Close' onclick='return MissionFolderClose();'>\n";

            if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) && ($aBerechtigung[$nBerID]['RW'] == 1))
            {
                if ($sMode != "mail")
                {
                    if (($sMode != "edit") &&                           // Nicht edit Modus
                        ($aTmpArg['nList'] != COMPLETED_CONTRACTS) &&   // Completed duerfen nicht veraendert werden
                        ($aTmpArg['WaIoRegion'] != WESTAFRICA))         // WESTAFRICA benoetigt diesen Button nicht
                    {
                        echo "<input type='button' value='Edit' id='Edit' name='Edit' class='button' onclick=\"EditModus('". $nMenuID ."', '". $aTmpArg['nList'] ."', '". $aTmpArg['nContractRefId'] ."');\">\n";
                        echo "<input type='button' id='MfPcaspDoc' name='MfPcaspDoc' value='Select PCASP Data' class='button' onclick=\"javascript:SetMfPcaspDoc('". $nMenuID ."', '". $aTmpArg['nContractRefId'] ."', '". $aTmpArg['nList'] ."');\">\n";
                    }
                    elseif ($sMode == "edit")                           // Edit Modus
                    {
                        echo "<input type='button' value='Save'   id='Save'   name='Save'   class='button' onclick=\"javascript:SaveMissionFolder('". $nMenuID ."', '". $aTmpArg['nList'] ."', '". $aTmpArg['nContractRefId'] ."');\">\n";
                        echo "<input type='button' value='Cancel' id='Cancel' name='Cancel' class='button' onclick=\"javascript:CancelEdit(". $nMenuID .", '". $aTmpArg['nList'] ."', '". $aTmpArg['nContractRefId'] ."');\">\n";
                    }
                }
            }

            if ($sMode != "edit")
            {
                if ($_SESSION['TmpShow'] != 1)                      // Tmp Show Access
                {
                    if ($sMode == "mail")
                        echo "<input type='button' id='SendeMail' name='SendeMail' value='Send Mail' class='button' onclick=\"javascript:SendMailMissionFolder('". $nMenuID ."', '". $aTmpArg['nList'] ."', '". $aTmpArg['nContractRefId'] ."');\">\n";
                    else
                    {
                        if ($aBerechtigung[$nBerID]['RW'] == 1)
                            echo "<input type='button' id='Mail' name='Mail' value='Mail Transit Folder' class='button' onclick=\"javascript:MailMissionFolder('". $nMenuID ."', '". $aTmpArg['nList'] ."', '". $aTmpArg['nContractRefId'] ."');\">\n";
                    }
                }
            }

            break;

        case "MrqNews":
            echo "<input type='button' value='Close' class='button' onclick=\"NewsClose();\">\n";
            break;

        case "MRQ_Stamm":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sMode == "edit")
                    echo "<input type='button' class='button' value='Save' onclick=\"javascript:MrqStammSave('". $nMenuID ."', 'save');\">\n";
                else
                    echo "<input type='button' class='button' value='Edit' onclick=\"javascript:MrqStammEdit('". $nMenuID ."', 'edit');\">\n";
            }
            break;

        case "MrqToDo":
            if ($aTmpArg['Back2Report'] == 1)
                echo "<input type='button' class='button' value='Close' onclick=\"return MrqToDoUnload();\">\n";
            else
                echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
            break;

        case "MyBrokersDetails":
            if ($sMode != 'edit' && $sMode != 'insert')
                echo "<input class='button' type='button' value='Close' onclick='return funClientDetails(\"close\");'>\n";

            if ($sMode == "edit")
            {
                echo "<input class='button' type='button' value='Cancel' onclick='return funClientDetails(\"cancel\");'>\n";
                echo "<input class='button' type='button' value='Save'   onclick='return funClientDetails(\"save\");'>\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sWert > 0)
                    echo "<input class='button' type='button' value='Edit'   onclick='return funClientDetails(\"edit\");'>\n";

                echo "<input class='button' type='button' value='Add new broker' onclick='return funClientDetails(\"new\");'>\n";
            }
            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
            break;

        case "PcaspMdQuali":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

            if (($sMode == "new") ||
                ($sMode == "newtype"))
            {
                echo "<input class='button' type='button' value='Cancel' onclick=\"return perform('cancel', 0, '". $sWert ."');\">\n";
                echo "<input class='button' type='button' value='Save'   onclick=\"return perform('save', 0, '". $sWert ."');\">\n";
            }
            elseif (($aBerechtigung[$nBerID]['RW'] == 1) &&
                    ($sMode != "edit"))
            {
                if ($sWert > 0)
                    echo "<input class='button' type='button' value='New'                    onclick=\"return perform('new',     0, '". $sWert ."');\">\n";
                else
                    echo "<input class='button' type='button' value='New Qualification Type' onclick=\"return perform('newtype', 0, '-1');\">\n";
            }

            break;

        case "PcaspStamm":
            if ($sMode != 'edit' && $sMode != 'new')
            {
                $aTmpArg['Back2Report'] == 1 ? $sEnd = "Close" : $sEnd = "Back";
                echo "<input class='button' type='button' value='". $sEnd ."' onclick=\"return funPcasp('". $sEnd ."', '". $sWert ."');\">\n";
            }

            if (($sMode == "edit") || ($sMode == "new"))
            {
                echo "<input class='button' type='button' value='Cancel' onclick=\"return funPcasp('cancel', '". $sWert ."', '". $aTmpArg['StammPmscId'] ."');\">\n";
                echo "<input class='button' type='button' value='Save'   onclick=\"return funPcasp('save', '". $sWert ."', '". $aTmpArg['StammPmscId'] ."');\">\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sWert > 0)
                    echo "<input class='button' type='button' value='Edit' onclick=\"return funPcasp('edit', '". $sWert ."', '". $aTmpArg['StammPmscId'] ."');\">\n";

                if (($sRoleID == CLIENT_PMSC) &&
                    ($aTmpArg['MissionFolder'] != 1))
                    echo "<input class='button' type='button' value='New' onclick=\"return funPcasp('new', '');\">\n";
            }
            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
            break;

        case "PersContInfo":
            echo "<input type='button' class='button' value='Close' onclick=\"return perform('close', '0');\">\n";
            break;

        case "PersContactReqInfo":
            echo "<input type='button' class='button' value='Close' onclick=\"return perform('close', '0');\">\n";
            break;

        case "PmscRemarks":
            echo "<input type='button' class='button' value='Close' onclick=\"return PmscRemarksUnload();\">\n";
            if ($sWert == 1)
                echo "<input type='button' class='button' value='Save'  onclick=\"javascript:PmscRemarksSave();\">\n";
            break;

        case "PmscShareOfCommission":
            echo "<input type='button' class='button' value='Close' onclick=\"return perform('close', '". $aTmpArg['WaIoRegion'] ."');\">\n";

            if (($sMode == "edit") || ($sMode == "new"))
            {
                echo "<input class='button' type='button' value='Cancel' onclick=\"return perform('cancel', '". $aTmpArg['WaIoRegion'] ."');\">\n";
                echo "<input class='button' type='button' value='Save'   onclick=\"return perform('save', '". $aTmpArg['WaIoRegion'] ."');\">\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                echo "<input class='button' type='button' value='New' onclick=\"return perform('new', '". $aTmpArg['WaIoRegion'] ."');\">\n";
                echo "<input class='button' type='button' value='Edit' onclick=\"return perform('edit', '". $aTmpArg['WaIoRegion'] ."');\">\n";
            }
            break;

        case "PmscVetting":
            if ($aTmpArg['RoleId'] == CLIENT_REEDER)
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";
            else
                echo "<input class='button' type='button' value='Close' onclick='return funPmscVetting(\"close\");'>\n";

            break;

        case "ProgConfig":
            echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";
            echo "<input class='button' type='button' value='Menu Position Management' onclick=\"location.href='MenuPosManagement.php?B=". $nMenuID ."&bk=conf'\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sMode == "edit")
                    echo "<input class='button' type='button' value='Save'   onclick='document.data.action=\"". $sOriginalFile ."?B=". $nMenuID ."&mode=save&link=". $sWert ."\";document.data.submit();'>\n";
                else
                    echo "<input class='button' type='button' value='Edit'   onclick='document.data.action=\"". $sOriginalFile ."?B=". $nMenuID ."&mode=edit&link=". $sWert ."\";document.data.submit();'>\n";
            }
            break;

        case "PuIClub":
            echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";

            if ((($sRoleID == CLIENT_REEDER) || (($sRoleID == CLIENT_MRQ) && $aTmpArg['nReederId'] != "")) && ($aBerechtigung[$nBerID]['RW'] == 1))
                echo "  <input class='button' type='button' value='New' onclick=\"javascript:perform('new', '0', '". $nMenuID ."', '". $aTmpArg['nReederId'] ."');\">\n";

            break;

        case "PuIDetails":
            if ($sMode != 'edit')
            {
                if ($aTmpArg['Back2Report'] == 1)
                    echo "  <input class='button' type='button' value='Close' onclick=\"javascript:funPuIDetails('Report');\">\n";
                else
                    echo "  <input class='button' type='button' value='Close' onclick=\"javascript:funPuIDetails('close');\">\n";
            }

            if (($sRoleID == CLIENT_REEDER) && ($sMode != 'edit'))
                echo "<input class='button' type='button' value='Upload' onclick=\"javascript:funPuIDetails('upload');\">\n";

            if ($sMode == "edit")
            {
                echo "<input class='button' type='button' value='Cancel' onclick=\"return funPuIDetails('cancel');\">\n";
                echo "<input class='button' type='button' value='Save'   onclick=\"return funPuIDetails('save');\">\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sWert > 0)
                    echo "<input class='button' type='button' value='Edit'   onclick=\"return funPuIDetails('edit');\">\n";
            }

            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
                break;

        case "ReederPmsc":
            if ($sMode != 'edit')
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";
            break;

        case "RegistManage":
            if ($aTmpArg['bShowDetails'] == true)
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='RegistManage.php?B=". $nMenuID ."&filter=". $aTmpArg['nFilter'] ."'\">\n";
            else
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";
            break;

        case "Reminder":
            echo "<input type='button' value='Close' class='button' onclick=\"return Perform('close');\">\n";
            echo "<input type='button' value='Create Reminder' class='button' onclick=\"return Perform('create');\">\n";
            break;

        case "ReportHistory":
            echo "<input class='button' type='button' value='Back' onclick=\"location.href='AdmTools.php?B=". $nMenuID ."'\">\n";
            break;

        case "shiptypes":
            if ($sMode == "edit" || $sMode == "insert")
                break;

            if ($sMenu == 'close')
                echo "<input type='button' value='Close' class='button' onclick=\"window.close();\">\n";
            else
                echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
                echo "<input type='button' value='New' class='button' onclick=\"javascript:data_doit('insert', 'wonder', '". $sMenu ."');\">\n";

            break;

        case "ShowPic":
            echo "<input type='button' value='Close' class='button' onclick=\"window.close();\">\n";
            break;

        case 'SimpleUpload':
            if ($sMode != 'edit' && $sMode != 'insert')
                echo "<input class='button' type='button' value='Close' onclick=\"return funSimpleUpload('close');\">\n";
            break;

        case "ShowTimezones":
            echo "<input type='button' class='button' value='Close' onclick='window.close();'>\n";
            break;

        case "TextTemplates":
            if ($aTmpArg['Back'] == 1)
                echo "  <input class='button' type='button' value='Close' onclick=\"javascript:TTClose();\">\n";
            else
            {
                echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";

                if (($aTmpArg['Reeder'] != "") &&
                    (($sMode == "edit") ||
                    ($sMode == "new")))
                {
                    echo "<input class='button' type='button' value='Cancel' onclick=\"return TTPerform(". $nMenuID .", '". $sOriginalFile ."', '". $aTmpArg['Reeder'] ."', 'cancel');\">\n";
                    echo "<input class='button' type='button' value='Save'   onclick=\"return TTPerform(". $nMenuID .", '". $sOriginalFile ."', '". $aTmpArg['Reeder'] ."','save');\">\n";
                }
                elseif (($aBerechtigung[$nBerID]['RW'] == 1) &&
                        ($aTmpArg['Reeder'] != ""))
                {
                    echo "<input class='button' type='button' value='New'    onclick=\"return TTPerform(". $nMenuID .", '". $sOriginalFile ."', '". $aTmpArg['Reeder'] ."','new');\">\n";
                    echo "<input class='button' type='button' value='Edit'   onclick=\"return TTPerform(". $nMenuID .", '". $sOriginalFile ."', '". $aTmpArg['Reeder'] ."','edit');\">\n";
                }
            }
            break;

        case "Usermanagement":
            echo "<input class='button' type='button' value='Back' onclick=\"location.href='Menu.php'\">\n";

            if ($sMode != "edit" && $sMode != "insert")
            {
                $bAdmin  = (strtoupper((string) GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN");

                if (($aBerechtigung[$nBerID]['RW'] == 1) || $bAdmin)
                {
                    echo "  <input class='button' type='button' value='New User' onclick=\"javascript:perform('insert', 'wonder', '". $sMenu ."');\">\n";

                    if ($bAdmin)                                            // sub-admins d�rfen dies nicht!
                        echo "  <input class='button' type='button' value='Menu Position Management' onclick=\"location.href='MenuPosManagement.php?B=". $nMenuID ."&amp;bk=usr'\">\n";

                    echo "  <input class='button' type='button' value='Menu Access Management' onclick=\"location.href='MenuAuthManagement.php?B=". $nMenuID ."'\">\n";
                }
            }
            break;

        case "UserMsg":
            echo "<input class='button' type='button' value='Back' onclick=\"location.href='UserVerwaltung.php?B=". $nMenuID ."'\">\n";

            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                echo "  <input class='button' type='button' value='New Message' onclick=\"javascript:new_save_doit('insert', 'wonder', '". $sWert ."');\">\n";
                if ($sMode == "insert")
                    echo "  <input class='button' type='button' value='Save'    onclick=\"javascript:new_save_doit('save', 'wonder', '". $sMenu ."', '". $sWert ."');\">\n";
            }
            break;

        case "Weapons":
            if ($sMode != 'edit' && $sMode != 'new')
            {
                $aTmpArg['Back2Report'] == 1 ? $sEnd = "Close" : $sEnd = "Back";
                echo "<input class='button' type='button' value='". $sEnd ."' onclick=\"return WeaponPerform('". $sOriginalFile ."', '". $sEnd ."', '". $nMenuID ."', '". $sWert ."', '". $aTmpArg['PmscId'] ."', '". $aTmpArg['Back2Report'] ."');\">\n";
            }

            if (($sMode == "edit") || ($sMode == "new"))
            {
                echo "<input class='button' type='button' value='Cancel' onclick=\"return WeaponPerform('". $sOriginalFile ."', 'cancel', '". $nMenuID ."', '". $sWert ."', '". $aTmpArg['PmscId'] ."', '". $aTmpArg['Back2Report'] ."');\">\n";
                echo "<input class='button' type='button' value='Save'   onclick=\"return WeaponPerform('". $sOriginalFile ."', 'save', '". $nMenuID ."', '". $sWert ."', '". $aTmpArg['PmscId'] ."', '". $aTmpArg['Back2Report'] ."');\">\n";
            }
            elseif ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($sWert > 0)                                     // ID (direkt Wahl)
                {
                    if ($aTmpArg['DontEdit'] == false)              // Darf editieren
                        echo "<input class='button' type='button' value='Edit' onclick=\"return WeaponPerform('". $sOriginalFile ."', 'edit', '". $nMenuID ."', '". $sWert ."', '". $aTmpArg['PmscId'] ."', '". $aTmpArg['Back2Report'] ."');\">\n";
                    elseif (($aTmpArg['DontEdit'] == true) &&       // Sold + Approved
                            ($sRoleID == CLIENT_MRQ))               // MRQ
                        echo "<input class='button' type='button' value='Edit' onclick=\"return WeaponPerform('". $sOriginalFile ."', 'edit', '". $nMenuID ."', '". $sWert ."', '". $aTmpArg['PmscId'] ."', '". $aTmpArg['Back2Report'] ."');\">\n";
                }

                if ((($sRoleID == CLIENT_PMSC) ||
                    ($sRoleID == CLIENT_MRQ)) &&
                    ($aTmpArg['PmscId'] > 0) &&
                    ($aTmpArg['MissionFolder'] != 1))
                    echo "<input class='button' type='button' value='New' onclick=\"return WeaponPerform('". $sOriginalFile ."', 'new', '". $nMenuID ."', '', '". $aTmpArg['PmscId'] ."', '". $aTmpArg['Back2Report'] ."');\">\n";
            }
            echo "<SPAN class='info' id='checking'>&nbsp;</SPAN>\n";
            break;

        case "WeeklyReports":
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php?B=". $nMenuID ."'\">\n";

            if (($aBerechtigung[$nBerID]['RW'] == 1) &&
                ($sMode != "edit"))
            {
                echo "<input class='button' type='button' value='Add new Report' onclick=\"funOpenUpload('". $nMenuID ."', 'WEEKLY_REPORT', 0, '". $sOriginalFile ."');\">\n";
            }
            break;

        default:
            if ($sMode != "edit" && $sMode != "insert")
                echo "          <input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
            break;
    } // switch


    switch ($sName)
    {
        case "Menu":
            break;

        case "Benutzerdaten Protokoll":
            if (strtoupper((string) GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN")
            {
                if ($aTmpArg['ViewPw'] == 1)
                    echo "<input type='button' value='Hide Passwords' class='button' onclick=\"location.href='userprot.php?B=". $nMenuID ."&p=". $aTmpArg['ViewPw'] ."&u=". $_GET['u'] ."'\">\n";
                else
                    echo "<input type='button' value='View Passwords' class='button' onclick=\"location.href='userprot.php?B=". $nMenuID ."&p=". $aTmpArg['ViewPw'] ."&u=". $_GET['u'] ."'\">\n";
            }

            if ($sRoleID == CLIENT_MRQ)
            {
                if ($aTmpArg['$bViewStatistic'] == false)
                    echo "<input type='button' value='Statistics' class='button' onclick=\"location.href='userprot.php?B=". $nMenuID ."&st=1'\">\n";
                else
                    echo "<input type='button' value='Export' class='button' onclick=\"location.href='userprot.php?B=". $nMenuID ."&st=1&ex=1&c=". $aTmpArg['CompanyId'] ."'\">\n";
            }
            break;

        case "Exchange":
            if ($sMode != "edit" && $sMode != "insert")
                echo "  <input type='button' value='New' class='button' onclick=\"javascript:exchange_doit('insert', 'wonder', '". $sMenu ."');\">\n";
            break;

        case "Stammdaten Protokoll":
            if ($aBerechtigung[$nBerID]['RW'] == 1)
            {
                if ($_GET['a'] == "all")
                    echo "<input type='button' value='Show New' class='button' onclick=\"location.href='stammprot.php?B=". $nMenuID ."&a=new'\">\n";
                else
                    echo "<input type='button' value='Show All' class='button' onclick=\"location.href='stammprot.php?B=". $nMenuID ."&a=all'\">\n";
                if (GetGroupByUserId($aBerechtigung[$nBerID]['UserID']) == "admin")
                    echo "<input type='button' value='Dispatch All' class='button' onclick=\"location.href='stammprot.php?B=". $nMenuID ."&a=dispatch'\">\n";
            }
            break;
    } // switch

    if ($sHelpFile != "")
    {
        $sHelpFileName = match ($sRoleID) {
            CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
            CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
            default => $bMrqHelp == true ? "M_".$sHelpFile : "",
        }; // switch

        if ($sHelpFileName != "")
            echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
    }

    if (($sName != "Menu") &&                                       // Nicht bei Menu
        ($sName != "MrqNews") &&                                    //  News
        ($sName != "PersContInfo") &&                               //  Contact Info selbst
        ($sRoleID != CLIENT_MRQ))                                   // Nicht bei MRQ
    {
        $aPersContact = GetPersonalContact($sRoleID);
        echo "<script type='text/javascript'> var aPersContact = ". json_encode($aPersContact, JSON_THROW_ON_ERROR) ."; </script>\n";
        $sUri = $_SERVER['REQUEST_URI'];
        echo "<input type='button' value='Your personal contact' class='button' onclick=\"PersonalContact(aPersContact, '". (is_countable($aPersContact) ? count($aPersContact) : 0) ."', '". $sName ."', '". $sTitle ."', '". $_SESSION['myid'] ."', '". $_SESSION['whoiswho'] ."', '". $_SERVER['HTTP_HOST'] ."', '". $sUri ."', '". $nMenuID ."', '". $sRoleID ."');\">\n";
    }

    if (($sName != "Menu") &&
        ($sName != "SimpleUpload") &&
        ($sRoleID == CLIENT_MRQ) &&
        ($sHelpFile != "") &&
        (IsAdmHelpButtonEntitled($_SESSION['UID']) == true))
    {
        echo "<input type='button' value='Admin Set Help' class='button' onclick=\"SetAdmHelp('". $sName ."', '". $nMenuID ."', '". $sOriginalFile ."', '". $sHelpFile ."');\">\n";
    }

    if ($sName != "Menu")
    {
        echo "</TD>\n";
        HtmlTrClose();                                              // TR Schliessen
    }

    if (!empty($sTitle) && $sTitle != "Menu")
    {
        HtmlTrOpen();                                               // TR Oeffnen
        echo "<TD colspan='". $nAnzTabs ."' class='ohne_rahmen' height='40' valign=bottom>\n";
        echo "<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ."</span>\n";
        echo "</TD>\n";
        HtmlTrClose();                                              // TR Schliessen
    }

    if ($sMsg != "")
    {
        HtmlTrOpen();                                               // TR Oeffnen
        echo "<TD colspan='". $nAnzTabs ."' class='ohne_rahmen' height='40' valign=bottom>\n";
        echo "<span class='error' id='error'> ". $sMsg ." </span>\n";
        echo "</TD>\n";
        HtmlTrClose();                                              // TR Schliessen
    }

} // HtmlBody()


//---------------------------------------------------------------------------
//- Name        :   HtmlBodyFoot                                            -
//- Descript    :   HTML Tab Header Ende                                    -
//- Args        :   (string) $sName     - Name der HTML Page/Funktion...    -
//- Ret-Values  :   keine (void)                                            -
//- created     :    1.07.2009 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function HtmlBodyFoot($sName)
{
    switch ($sName)
    {
        case 'Menu':
            echo "      </form>\n";
            echo "  </body>\n";
            break;

        default:
            echo "      </TABLE>\n";
            echo "      </form>\n";
            echo "  </body>\n";
            break;
    } // switch
} // HtmlBodyFoot()


//---------------------------------------------------------------------------
//- Name        :   HtmlEmptyTabColums                                      -
//- Descript    :   Leere HTML Tab Spalten erzeugen                         -
//- Args        :   (int) $nAnzahl      - Anzahl leere td Spalten           -
//-                 (string) $sClass    - CSS Class                         -
//-                 (string) $sStyle    - Style                             -
//- Ret-Values  :   keine (void)                                            -
//- created     :   15.10.2010 - B. Fischer                                 -
//- change      :    5.01.2015 - B. Fischer                                 -
//-                     - Wenn nAnzahl = 0, sofort zurueck                  -
//---------------------------------------------------------------------------

function HtmlEmptyTabColums($nAnzahl, $sClass = "", $sStyle = "")
{
    if ($nAnzahl == 0)
        return;

    $sMyStyle = "style='width:".(100 / $nAnzahl)."%; font-size:1pt; height:0px; padding:0px; margin:0px;";
    $sStyle != "" ? $sMyStyle .= $sStyle."'" : $sMyStyle .= "'";
    $sClass != "" ? $sClass = "class='".$sClass."'" : $sClass = "";

    echo "<TR>\n";
    for ($i = 0; $i < $nAnzahl; $i++)
    {
        echo "<TH ". $sClass ." ". $sMyStyle .">&nbsp;</TH>\n";
    } // for
    echo "</TR>\n";
} // HtmlEmptyTabColums()


//---------------------------------------------------------------------------
//- Name        :   HtmlFoot                                                -
//- Descript    :   HTML Seitenende ausgeben                                -
//- Args        :   (string) $sName     - Name der Page                     -
//- Ret-Values  :   keine (void)                                            -
//- created     :    1.07.2009 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function HtmlFoot($sName)
{
    switch ($sName)
    {
        default:
            echo "</HTML>\n";
            break;
    } // switch
} // HtmlFoot()


//---------------------------------------------------------------------------
//- Name        :   HtmlHeader                                              -
//- Descript    :   HTML Header erzeugen                                    -
//- Args        :   (string) $sName         - Name der HTML Page/Funktion.. -
//-                 (string) $sOriginalFile - Base Filename                 -
//-                 (string) $sTitle        - HTML Seitentitel              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sFunction     - JavaScriptFunktion            -
//-                 (string) $sJSFile       - Java Script File              -
//-                 (string) $sJSFile2      - Java Script File 2            -
//- Ret-Values  :   keine (void)                                            -
//- created     :    1.07.2009 - B. Fischer                                 -
//- change      :   11.12.2012 - B. Fischer                                 -
//-                         - $sJSFile2 zugefuegt                           -
//-                 28.12.2012 - B. Fischer                                 -
//-                         - IE Kompatibilitaetsmodus eingebunden          -
//-                  8.01.2013 - B. Fischer                                 -
//-                         - IE Kompatibilitaetsmodus wieder entfernt      -
//-                 18.08.2014 - B. Fischer                                 -
//-                     - $bMo Kennzeichnung eines Modalen Dialogs zugefuegt-
//-                 12.01.2015 - B. Fischer                                 -
//-                     - IE Quirks Mode -> IE 8 (aber auskommentiert)      -
//---------------------------------------------------------------------------

function HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sFunction = "", $sJSFile = "", $sJSFile2 = "", $sJSFile3 = "", $bMo = false)
{
    echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
//  echo "<!DOCTYPE html>\n";

    echo "\n<HTML>\n";
    echo "  <HEAD>\n";
    echo "  <META http-equiv='X-UA-Compatible' content='IE=8' />\n";
    echo "  <META name='author' content='C@mper' />\n";
    echo "  <META name='robots' content='noindex' />\n";
//  echo "  <META http-equiv='X-UA-Compatible' content='IE=EmulateIE7' />\n";
//  echo "  <META http-equiv='X-UA-Compatible' content='IE=8' />\n";
    echo "  <TITLE> ". $sTitle ."</title>\n";
    echo "  <link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";
echo "  <link rel=\"stylesheet\" type=\"text/css\" href=\"css/Menu.css\">\n";
    echo "  <link rel=\"SHORTCUT ICON\" href=\"images/MRQ.ico\">\n";
    echo "  <META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";
//  echo "  <META http-equiv=Content-Type content=\"text/html; charset=utf-8\">\n";

    if ($bMo == true)
        echo "  <base target='_self'>\n";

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

            function funOrder(s_spalte, sFilter)
            {
                document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'';
                document.data.submit();
            }  // funOrder()


            function funOrderTab(s_spalte, sFilter, sShow, sAddStr)
            {
                document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&a='+sShow+sAddStr+'';
                document.data.submit();
            }  // funOrderTab()


            function funOrder_Company(s_spalte, sFilter, menu)
            {
                document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&m='+menu+'';
                document.cc.submit();
            }  // funOrder_Company()


            function doit(mode, key)
            {
                if (mode == 'delete')
                {
                    if (!confirm('You really want to delete this?') == true)
                        return;
                }

                document.data.action=\"". $sOriginalFile ."?B=". $nMenuID ."&mode=\"+mode+\"&key=\"+key;
                document.data.submit();
            } // doit()


            function data_doit(mode, key, menu)
            {
                if (mode == 'delete')
                {
                    if (!confirm('You really want to delete this?') == true)
                        return;
                }

                document.data.action=\"". $sOriginalFile ."?B=". $nMenuID ."&mode=\"+mode+\"&key=\"+key+\"&m=\"+menu;
                document.data.submit();
            } // data_doit()


            function funCheckDate(element, bezeichnung)
            {
                var d = new Date();

                if (element.value == \"\")
                    return false;

                d = CheckDate(element.value);

                if (d == false)
                {
                    alert(\"Wrong Date of \"+bezeichnung+\": \"+element.value+\". Use DD.MM.YYYY. \\n The wrong data will be removed\");
                    document.data.focus();
                    element.value = \"\";
                    element.focus();
                }
                else
                {
                    element.value = d;
                }
            } // funCheckDate()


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
        echo "<script type='text/javascript' src='jscript/xbtooltip.js'></script>\n";

    echo "  </HEAD>\n";
} // HtmlHeader()


//---------------------------------------------------------------------------
//- Name        :   HtmlLeerTd                                              -
//- Descript    :   HTML leeres Tabellenelement ausgeben                    -
//- Args        :   (int)    $nColspan  - Anzahl Tabellenspalten            -
//-                 (string) $sClass    - CSS Class                         -
//- Ret-Values  :   keine (void)                                            -
//- created     :   25.01.2011 - B. Fischer                                 -
//- change      :   30.01.2015 - B. Fischer                                 -
//-                     - $sTdAdd zugefuegt                                 -
//---------------------------------------------------------------------------

function HtmlLeerTd($nColspan, $sClass = "", $sStyle = "", $sTdAdd = "")
{
    $sClass != "" ? $sClass = "class='".$sClass."'" : "";
    $sStyle != "" ? $sStyle = "style='".$sStyle."'" : "";

    if ($nColspan > 0)
        echo "<TD colspan='". $nColspan ."' ". $sClass ." ". $sStyle ." ". $sTdAdd ."> &nbsp; </TD>\n";
} // HtmlLeerTd()


//---------------------------------------------------------------------------
//- Name        :   HtmlMakeInputField                                      -
//- Descript    :   HTML Eingabefeld erstellen oder wenn ReadOnly gesetzt   -
//-                     Text nur Anzeigen                                   -
//- Args        :   (string)  $sName        - Feldname                      -
//-                 (string)  $sType        - Feldtyp                       -
//-                 (string)  $sValueClass  - CSS Class Value               -
//-                 (string)  $sValue       - Wert                          -
//-                 (bool)    $bReadOnly    - Eingabefeld oder nur Ausgabe  -
//-                 (string)  $sInputAdd    - zus. Input Text/Funktion/Opt. -
//-                 (string)  $sStyle       - Style format                  -
//-                 (string)  $sJS          - JavaScript                    -
//-                 (int)     $nColspan     - TD colspan                    -
//-                 (string)  $sTdAdd       - Zusatz fuer  td tag           -
//-                 (string)  $sAddText     - Text der hinter Input soll    -
//-                 (int)     $nTabIndex    - Tab Index                     -
//-                 (bool)    $bWithTitle   - Mit Titelanzeige              -
//-                 (bool)    $bRadioValue  - Value bei Radio anzeigen      -
//-                 (string)  $sVorText     - Vortext                       -
//- Ret-Values  :   keine (void)                                            -
//- created     :   12.01.2011 - B. Fischer                                 -
//- changes     :   27.01.2014 - B. Fischer                                 -
//-                     $bWithTitle zugefuegt (Tooltip on/off)              -
//-                 30.09.2014 - B. Fischer                                 -
//-                     - $bRadioValue zugefuegt                            -
//-                 16.10.2017 - B. Fischer                                 -
//-                     - $sVorText zugefuegt                               -
//-                 20.03.2018 - B. Fischer                                 -
//-                     - Fehler mit Anfuehrungsstrichen im Value behoben   -
//---------------------------------------------------------------------------

function HtmlMakeInputField($sName, $sType, $sValueClass, $sValue, $bReadOnly = false, $sStyle = "", $sInputAdd = "", $sJS = "", $nColspan = 1, $sTdAdd = "", $sAddText = "", $bExport = false, $nTabIndex = 0, $bWithTitle = true, $bRadioValue = true, $sVorText = "")
{
    $sTitle = null;
    $sReadOnly = '';
    $sTabindex = '';

    if ($sType != "button")
    {
        $bReadOnly == true ? $sReadOnly     = "readonly='readonly'"     : $sReadOnly = "";
        $bReadOnly == true ? $sValueClass   .= " background_inactive"   : "";
    }

    if (($nTabIndex > 0) && ($bReadOnly == false))
        $sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

    if ($bExport == false)
    {
        if ($sType != "hidden")
        {
            if ($sTdAdd != "NoTD")
                echo "<TD colspan='". $nColspan ."' ". $sTdAdd .">\n";
        }
    }

    if ($sType == "radio")
    {
        if (($sValue != "") &&
            ($bRadioValue == true))
            echo " ". $sValue.": <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='". $sStyle ."' name='". $sName ."' id='". $sName ."' type='". $sType ."' value='". $sValue ."' ". $sJS .">\n";
        else
            echo "<INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='". $sStyle ."' name='". $sName ."' id='". $sName ."' type='". $sType ."' value='". $sValue ."' ". $sJS .">\n";
    }
    else
    {
        if ($bWithTitle == true)
            $sTitle = "title='". $sName ."'";

        if ($bExport == false)
        {
            if (($nPos = strpos((string) $sValue, '"')) != false)            // Anfuerungsstriche muessen im Value anders behandelt werden
            {
                echo "". $sVorText ."<INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='". $sStyle ."' name='". $sName ."' id='". $sName ."' ". $sTitle ." type='". $sType ."' value='". $sValue ."' ". $sTabindex ." ". $sJS .">\n";
            }
            else
            {
                echo "". $sVorText ."<INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='". $sStyle ."' name='". $sName ."' id='". $sName ."' ". $sTitle ." type='". $sType ."' value=\"". $sValue ."\" ". $sTabindex ." ". $sJS .">\n";
            }
        }
        else
            HtmlMakeLabel($sValue, $sValueClass, $sStyle, $nColspan);       // Label anzeigen
    }

    if ($sAddText != "")
        echo "". $sAddText ."\n";

    if ($bExport == false)
    {
        if ($sType != "hidden")
        {
            if ($sTdAdd != "NoTD")
                echo "</TD>\n";
        }
    }
} // HtmlMakeInputField()


//---------------------------------------------------------------------------
//- Name        :   HtmlMakeLabel                                           -
//- Descript    :   HTML Eingabefeld erstellen oder wenn ReadOnly gesetzt   -
//-                     Text nur Anzeigen                                   -
//- Args        :   (string)  $sLabel           - Feldbeschreibung          -
//-                 (string)  $sLabelClass      - CSS Class Label           -
//-                 (string)  $sStyle           - Style format              -
//-                 (int)     $nColspan         - TD colspan                -
//-                 (bool)    $bMandantoryField - Pflichtfeld               -
//-                 (string)  $sTdAdd           - TD zusaetze               -
//- Ret-Values  :   keine (void)                                            -
//- created     :   12.01.2011 - B. Fischer                                 -
//- changes     :    8.01.2013 - B. Fischer                                 -
//-                     - $sTdAdd zugefuegt                                 -
//---------------------------------------------------------------------------

function HtmlMakeLabel($sLabel, $sLabelClass = "", $sStyle = "", $nColspan = 1, $bMandantoryField = false, $sTdAdd = "")
{
    $sStyle      != "" ?    $sStyle      = "style='".$sStyle."'"        : $sStyle       = "";
    $sLabelClass != "" ?    $sLabelClass = "class='".$sLabelClass."'"   : $sLabelClass  = "";

    if ($bMandantoryField == true)
        echo "<TD colspan='". $nColspan ."' ". $sTdAdd ." ". $sLabelClass ." ". $sStyle ."> ". $sLabel ." <span class='MandantoryField'>*</span></TD>\n";
    else
        echo "<TD colspan='". $nColspan ."' ". $sTdAdd ." ". $sLabelClass ." ". $sStyle ."> ". $sLabel ."</TD>\n";
} // HtmlMakeLabel()


//---------------------------------------------------------------------------
//- Name        :   HTMLSpaceline                                           -
//- Descript    :   Leerzeile (space) ausgeben                              -
//-                     Dieser Leerbereich wird mittels einer Grafik erzeugt-
//-                     welche mit width + height Pixelgenau in der Groesse -
//-                     variiert werden kann.                               -
//- Args        :   (string) $sCssClass         - CSS Klasse                -
//-                 (int)    $nColspan          - colspan der Tabelle       -
//-                 (int)    $nWidth            - Breite                    -
//-                 (int)    $nHeight           - Hoehe                     -
//- Ret-Values  :   keine (void)                                            -
//- created     :   17.12.2006 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function HTMLSpaceline($sCssClass, $nColspan, $nWidth = 0, $nHeight = 0)
{
    echo "<TR><TD width='100%' colspan='". $nColspan ."' class='". $sCssClass ."'><IMG height='". $nHeight ."' width='". $nWidth ."' src='images/spacer.gif' alt=''></TD></TR>\n";
} // HTMLSpaceline


//---------------------------------------------------------------------------
//- Name        :   HtmlSubTableStart                                       -
//- Descript    :   Anlegen einer inneren HTML Tabelle                      -
//- Args        :   (int)    $nColspan      - Tabellenspalten               -
//-                 (string) $sClass        - CSS Classe                    -
//-                 (string) $sStyle        - Style fuer Rahmen             -
//-                 (string) $sId           - ID fuer Tabelle 2             -
//-                 (string) $sLabelClass   - Label Class                   -
//-                 (int)    $nInnerColspan - Innerer Colspan               -
//-                 (int)    $nColspan1Tab  - Breite der Original Tabelle   -
//- Ret-Values  :   keine (void)                                            -
//- created     :   13.08.2010 - B. Fischer                                 -
//- change      :   19.12.2012 - B. Fischer                                 -
//-                     - $sLabelClass zugefuegt                            -
//---------------------------------------------------------------------------

function HtmlSubTableStart($nColspan = 0, $sClass = "datentabelle", $sStyle = "border:dotted black 1px;", $sLabel = "", $sId = "datentabelle2", $sLabelClass = "titel", $nInnerColspan = 0, $nColspan1Tab = 0, $nWidth = 100)
{
    $sColspan       = $nColspan > 0      ? "colspan=". $nColspan .""        : "";
    $sInnerColspan  = $nInnerColspan > 0 ? "colspan=". $nInnerColspan .""   : "";

    echo "<TR><TD class='ohne_rahmen' style='width:100%;' colspan='". $nColspan1Tab ."' >\n";
    echo "<TABLE id='datentabelle1' cellSpacing='1' cellPadding='1' width='". $nWidth ."%' border='0' class='". $sClass ."'>\n";
    echo "<TR>\n";
    echo "  <TD class='ohne_rahmen' style='". $sStyle ."' ". $sColspan .">\n";
    echo "      <TABLE id='". $sId ."' cellSpacing='1' cellPadding='1' width='100%' border='0' >\n";// class='". $sClass ."'>\n";

    if ($sLabel != "")
    {
        echo "      <TR>\n";
        echo "          <TD class='". $sLabelClass ."' $sInnerColspan>\n";
        echo "              ". $sLabel ."\n";
        echo "          </TD>\n";
        echo "      </TR>\n";
    }
} // HtmlSubTableStart()


//---------------------------------------------------------------------------
//- Name        :   HtmlSubTableEnd                                         -
//- Descript    :   Beenden der inneren HTML Tabelle                        -
//- Args        :   (int) $nColspan     =   Anzahl zusaetzliche Tabspalten  -
//- Ret-Values  :   keine (void)                                            -
//- created     :   13.08.2010 - B. Fischer                                 -
//- change      :   19.12.2012 - B. Fischer                                 -
//-                     - $nColspan zugefuegt                               -
//---------------------------------------------------------------------------

function HtmlSubTableEnd($nColspan = 0)
{
    echo "      </TABLE>\n";
    echo "  </TD>\n";
    echo "</TR>\n";
    echo "</TABLE>\n";
    echo "</TD>\n";

    if ($nColspan > 0)
        HtmlLeerTd($nColspan, "ohne_rahmen");

    echo "</TR>\n";
} // HtmlSubTableEnd()


//---------------------------------------------------------------------------
//- Name        :   HtmlTabHeader                                           -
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
//- created     :   30.06.2009 - B. Fischer                                 -
//- change      :    7.05.2013 - B. Fischer                                 -
//-                     - Sort Ausnahmen zugefuegt                          -
//-                  5.09.2013 - B. Fischer                                 -
//-                     - $nTableWith  zugefuegt                            -
//-                 19.06.2014 - B. Fischer                                 -
//-                     - $nColspan zugefuegt                               -
//-                 12.10.2017 - B. Fischer                                 -
//-                     - $aColumnSort zugefuegt                            -
//---------------------------------------------------------------------------

function HtmlTabHeader($sName, $aColumnheader, $aDbFields, $nFilter = 0, $sWrap = "nowrap", $nAnzLeer = 0, $sShow = "", $sAddStr = "", $bSort = false, $bReadOnly = false, $bExport = false, $aColumsize = [], $nTableWidth = 100, $nColspan = 1, $aColumnSort = [])
{
    $bExport == true ? $nBorder = 1  : $nBorder = 0;
    $bExport == true ? $nAnzLeer = 0 : "";

    switch ($sName)
    {
        case 'vessels':
            break;

        default:
            echo "  <TR><TD class='ohne_rahmen' colspan='". $nColspan ."'>\n";
            break;
    } // switch

    $sTableWidthAdd = "";
    $sTableWidthAdd = $nTableWidth > 0 ? " width:". $nTableWidth ."%;" : "";
    echo "<TABLE id='headertable' class='table' style='margin-top:10px; border:solid 1px;". $sTableWidthAdd ."'>\n";
    echo "  <thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
    foreach ($aColumnheader AS $nKey => $sHeader)
    {
        $aDbFields[$nKey] != "" ? $sFn = $aDbFields[$nKey] : "";

        if (($sName == "Benutzerdaten Protokoll") && ($sHeader == "Password") && ($bReadOnly == 0))
            ;
        else
        {
            !empty($aColumsize) ? $sWidth = "width:".$aColumsize[$nKey].";" : $sWidth = "";
            echo "  <th class='tabheader' style='". $sWidth ." vertical-align:top;' ". $sWrap .">". $sHeader ."";

            if (($bSort == true) ||                                 // Global Sort
                ($aColumnSort[$nKey] == true))                      // Column Sort
            {
                switch ($sHeader)                                   // Sort Ausnahmen Columnheader
                {
                    case "active":
                    case "Export<br>Button":
                    case "Sub<br>Admin":

                    case "Select":
                    case "Flagstate approval until":
                    case "ready to operate":
                    case "Audited Transits offered":
                    case "Flagstate<BR>Details":
                        break;

                    default:
                        switch ($sName)
                        {
                            default:
                                echo "<span style='white-space:pre;'>";
                                echo "&nbsp;&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_oben_b.gif' border=0></a>".
                                     "&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."%20DESC\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_unten_b.gif' border=0></a>";
                                echo "</span>";
                                break;
                        } // switch
                        break;
                } // switch
            }
        }
        echo "</TH>\n";
    } // foreach


//---
//- Tabellenverlaengerung fuer z.B. Buttons
//---
    switch ($sName)
    {
        case "Stammdaten Protokoll":
            if ($bReadOnly)
                echo "  <th class='tabheader' style='vertical-align: top;'>&nbsp;</th>\n";
            else
            {
                echo "  <th class='tabheader' style='vertical-align: top;'>&nbsp;</th>\n";
                echo "  <th class='tabheader' style='vertical-align: top;'>&nbsp;</th>\n";
            }
            break;

        default:
            if ($nAnzLeer > 0)
                echo "  <th class='tabheader' colspan=". $nAnzLeer ." style='width:1%' style='vertical-align: top;'>&nbsp;</th>\n";
            break;
    } // switch

    echo "  </TR></thead>\n";
} // HtmlTabHeader()


//---------------------------------------------------------------------------
//- Name        :   HtmlTabHeaderFoot                                       -
//- Descript    :   HTML Tab Header Ende                                    -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :    1.07.2009 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function HtmlTabHeaderFoot($sName = '')
{
    echo "  </TABLE>\n";

    switch ($sName)
    {
        case 'ClientDetails':
        case 'vessels':
            break;

        default:
            echo "  </TD></TR>\n";
            break;
    } // switch
} // HtmlTabHeaderFoot


//---------------------------------------------------------------------------
//- Name        :   HtmlTrClose                                             -
//- Descript    :   HTML Table Row Close                                    -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   18.01.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function HtmlTrClose()
{
    echo "</TR>\n";
} // HtmlTrClose()


//---------------------------------------------------------------------------
//- Name        :   HtmlTrOpen                                              -
//- Descript    :   HTML Table Row Open                                     -
//- Args        :   (string) $sTrAdd    - Add zum TR                        -
//- Ret-Values  :   keine (void)                                            -
//- created     :   18.01.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function HtmlTrOpen($sTrAdd = "")
{
    echo "<TR ". $sTrAdd .">\n";
} // HtmlTrOpen()


//---------------------------------------------------------------------------
//- Name        :   InvoicePrint                                            -
//- Descript    :   Druck der Rechnung initieren                            -
//- Args        :   (boot)  $bIssue         - Issue durchfueren             -
//-                 (bool)  $bDraft         - Draft einfuegen               -
//-                 (int)   $nInvoiceId     - Invoice ID                    -
//-                 (int)   $nCoId          - Contract ID                   -
//-                 (bool)  $bFinal         - Final / Provisional           -
//-                 (int)   $nReceiver      - Receiver (Role)               -
//- Ret-Values  :   keine (void)                                            -
//- created     :   17.10.2013 - B. Fischer                                 -
//- change      :   12.02.2014 - B. Fischer                                 -
//-                     - Erzeugen der MRQ Provisionsabrechnung zugefuegt   -
//-                 11.08.2015 - B. Fischer                                 -
//-                     - Neuese Invoice Verfahren eingebunden              -
//-                         - CreatePdfInvoicePmscFinal() eingebunden       -
//-                         - CreatePdfInvoiceMrqFinal()  eingebunden       -
//-                     - SendEmailAlert() eingebunden                      -
//---------------------------------------------------------------------------

function InvoicePrint($bIssue, $bDraft, $nInvoiceId, $nCoId, $bFinal, $nReceiver)
{
    $aInvoiceAmount = null;
    $bSqlExecAUS = null;
    $sDefaultFileName   = '.pdf';                                   // PDF Extension
    $bNewInvoice        = IsFinalInvoiceApproved($nInvoiceId);      // Neues / altes Invoice Verfahren (Neue werden approved)
    $pdf                = new PDF();                                // neues PDF Object

    $bIssue == true ? $bDraft = false : "";


    if ($nReceiver == CLIENT_PMSC)
    {
        if ($bNewInvoice == true)                                   // neues Invoice Verfahren
            $aInvoiceAmount = CreatePdfInvoicePmscFinal($pdf, $nInvoiceId, $nCoId, true, false, true);      // Neue Invoice -> PMSC
        else                                                        // altes Invoice Verfahren
            $aInvoiceAmount = CreateInvoicePmscPdf($pdf, $nInvoiceId, $nCoId, $bFinal, $bDraft, $bIssue);   // Alte Invoice
    }

    if ($bIssue == true)
    {
        if ($bNewInvoice == true)                                       // neues Invoice Verfahren
            $sDefaultFileName = "PA_".$nInvoiceId.$sDefaultFileName;    // Default Filenamen anlegen
        else                                                            // altes Invoice Verfahren
        {
            if ($bFinal == true)                                            // Final Invoice
                $sDefaultFileName = "FInv_".$nInvoiceId.$sDefaultFileName;  // Default Filenamen anlegen
            else                                                            // Provisional Invoice
                $sDefaultFileName = "PInv_".$nInvoiceId.$sDefaultFileName;  // Default Filenamen anlegen
        }

        $sFilename  = GetRandFilename($sDefaultFileName);           // Filenamen erzeugen

        $sPath      = "Documents/Contracts/".$nCoId;                // Path
        $sDestFile  = $sPath.'/'.$sFilename;                        // Zielverzeichnis

        if (!is_dir($sPath))                                        // Wenn Verzeichnis noch noch nicht vorhanden
            @mkdir($sPath, 0777);                                   // Anlegen

        $pdf->Output($sDestFile, "F");                              // PDF File speichern

        SetIssue2Invoice($nInvoiceId, $nCoId, $bFinal, $aInvoiceAmount, $sPath, $sFilename, $nReceiver);
    }


//---
//- MRQ Provisionsabrechnung erzeugen
//---
    if ($nReceiver == CLIENT_PMSC)
    {
        $pdf  = new PDF();                                          // Neues PDF Object
        $sDefaultFileName   = '.pdf';                               // PDF Extension

        if ($bNewInvoice == true)                                   // neues Invoice Verfahren
        {
            CreatePdfInvoiceMrqFinal($pdf, $nInvoiceId, $nCoId, true, false, true); // Invoicd -> MRQ PMSC
            $sDefaultFileName = "MRQ_".$nInvoiceId.$sDefaultFileName;   // Default Filenamen anlegen
        }
        else                                                        // altes Invoice Verfahren
        {
            CreateInvoiceMrq2PmscPdf($pdf, $aInvoiceAmount, $nInvoiceId, $nCoId, $bFinal, $bDraft, $bIssue);

            if ($bFinal == true)                                            // Final Invoice
                $sDefaultFileName = "MFInv_".$nInvoiceId.$sDefaultFileName; // Default Filenamen anlegen
            else                                                            // Provisional Invoice
                $sDefaultFileName = "MPInv_".$nInvoiceId.$sDefaultFileName; // Default Filenamen anlegen
        }

        $sFilename        = GetRandFilename($sDefaultFileName);     // Filenamen erzeugen
        $sPath            = "Documents/Contracts/".$nCoId;          // Path
        $sDestFile        = $sPath.'/'.$sFilename;                  // Zielverzeichnis

        if (!is_dir($sPath))                                        // Wenn Verzeichnis noch noch nicht vorhanden
            @mkdir($sPath, 0777);                                   // Anlegen
        $pdf->Output($sDestFile, "F");                              // PDF File speichern

        $sTable = $bFinal == true ? "InvoiceFinal" : "InvoiceProvisional";

        $sSqlInvoice = "    UPDATE  ". $sTable ."
                            SET     FilenameMrq  = '". $sFilename ."'
                                    , InvoiceDateMrq = CURRENT_TIMESTAMP

                            WHERE   ID  = ". $nInvoiceId ."
                                    AND ContractRefID = ". $nCoId ."
                    ;";
        //ProtocN("LIB: sSqlInvoice", $sSqlInvoice, false, __FUNCTION__, __LINE__, "test.log");

        if ($bSqlExecAUS == false)
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSqlInvoice);
            unset($db);

            if ($aDbResult == false)
            {
                protoc("InvoicePrint: Problems occurred when saving", $sSqlInvoice, "Err.log");
            }
            else
            {
                $aAddArgs = [];                                    // Argumentenarray anlegen
                $aAddArgs['Path']       = $sPath;                       // Pfad -> array
                $aAddArgs['FileName']   = $sFilename;                   // Invoice -> array
                $aAddArgs['InvoiceId']  = $nInvoiceId;                  // Invoice Id -> array
                SendEmailAlert(9, $nCoId, "", CLIENT_MRQ, __FUNCTION__, __LINE__, $aAddArgs); // 9 = NewFinalInvoice Alert
            }
        }
    }
} // InvoicePrint()


//---------------------------------------------------------------------------
//- Name        :   InsertContractLastAction                                -
//- Descript    :   Letzte Aktion am Contract speichern                     -
//- Args        :   (int)    $nContractID       - Contract Ref ID           -
//-                 (string) $sActionText       - Letzte Aktion             -
//- Ret-Values  :   keine (void)                                            -
//- created     :   10.07.2013 - B. Fischer                                 -
//- change      :    4.11.2013 - B. Fischer                                 -
//-                     - Eigene Eintraege werden als gelesen markiert      -
//---------------------------------------------------------------------------

function InsertContractLastAction($nContractId, $sActionText)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern

    $sDbSeenVar     = "";
    $sDbSeenValue   = "";
    $sDbByVar       = "";
    $sDbByValue     = "";
    $sDbDateVar     = "";
    $sDbDateValue   = "";

    //printf("LIB - InsertContractLastAction. nContractID=(%s), sActionText=(%s), RoleID=(%s)<br>\n", $nContractId, $sActionText, $_SESSION['Role']);

    switch ($_SESSION['Role'])
    {
        case CLIENT_REEDER:
        case CLIENT_BROKER:
            $sDbSeenVar = ", SeenSo";
            $sDbSeenValue = ", 1";
            $sDbByVar = ", SeenSoUserID";
            $sDbByValue = ", ".$_SESSION['myid'];
            $sDbDateVar = ", SeenSoDate";
            $sDbDateValue = ", CURRENT_TIMESTAMP";
            break;

        case CLIENT_PMSC:
            $sDbSeenVar = ", SeenPmsc";
            $sDbSeenValue = ", 1";
            $sDbByVar = ", SeenPmscUserID";
            $sDbByValue = ", ".$_SESSION['myid'];
            $sDbDateVar = ", SeenPmscDate";
            $sDbDateValue = ", CURRENT_TIMESTAMP";
            break;

        default:
            break;

    } // switch

    $sSql = "INSERT INTO    ContractLastAction
                            (
                                ContractRefID
                                , ActionText
                                , ActionDate
                                , DoneByUserID
                                ". $sDbSeenVar ."
                                ". $sDbByVar ."
                                ". $sDbDateVar ."
                            )
                    VALUES
                            (
                                ". $nContractId ."
                                , '". $sActionText ."'
                                , CURRENT_TIMESTAMP
                                , ". $_SESSION['myid'] ."
                                ". $sDbSeenValue ."
                                ". $sDbByValue ."
                                ". $sDbDateValue ."
                            )
            ;";

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSql);
        unset($db);
    }
} // InsertContractLastAction()


//---------------------------------------------------------------------------
//- Name        :   InsertContractNotice                                    -
//- Descript    :   Notiz in Contract speichern                             -
//- Args        :   (int)    $nContractID       - Contract Ref ID           -
//-                 (string) $sNoticeText       - Notiz                     -
//- Ret-Values  :   keine (void)                                            -
//- created     :   14.10.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function InsertContractNotice($nContractId, $sNoticeText)
{
    $sMsg = null;
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern


    $sNoticeText = ltrim((string) $sNoticeText);
    $sNoticeText = ConvertStr($sNoticeText);

    if ($sNoticeText != "")                                             // Wenn neuer Text vorhanden
    {
        $sMe         = $_SESSION['whoiswho'];
        $sNoticeText = date('d.m.Y H:i:s') . " - ". $sMe .": ".$sNoticeText . "\n\n";
    }

    $sSqlNotice = "INSERT INTO ContractNotice
                                    (
                                        ContractRefID
                                        , NoticeDate
                                        , NoticeUserID
                                        , NoticeText
                                    )
                                VALUES
                                    (
                                        ". $nContractId ."
                                        , CURRENT_TIMESTAMP
                                        , ". $_SESSION['myid'] ."
                                        , '". $sNoticeText ."'
                                    )
                ;";

    //ProtocN("LIB: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSqlNotice);
        unset($db);

        if ($aDbResult == false)
        {
            ProtocN("LIB: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg .= "Contracts: Problems occurred when saving <br>";
        }
    }
    else
        ProtocN("LIB: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

} // InsertContractNotice()


//---------------------------------------------------------------------------
//- Name        :   IsAdmHelpButtonEntitled                                 -
//- Descript    :   Ermitteln der User Adm Help Button Berechtigung hat     -
//- Args        :   (int)   $nUserID        - User ID                       -
//- Ret-Values  :   (bool)  $bAdmHelpButton - TRUE = Berechtigt / FALSE- Nein-
//- created     :   11.04.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function IsAdmHelpButtonEntitled($nUserID)
{
    $bAdmHelpButton = "";
    $sSql = "SELECT AdmHelpButton FROM lov_user WHERE User_ID='". $nUserID ."';";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $bAdmHelpButton);
    unset($db);

    return $bAdmHelpButton;
} // IsAdmHelpButtonEntitled()


//---------------------------------------------------------------------------
//- Name        :   IsContractUrgent                                        -
//- Descript    :   Ermitteln, ob Contract Urgent Markiert ist              -
//- Args        :   (int)   $nContractRefId - Contract Ref ID               -
//- Ret-Values  :   (int)   $nUrgent        - 1 = urgent / 0 - Nein         -
//- created     :    5.03.2015 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function IsContractUrgent($nContractRefId)
{
    $nUrgent = "";

    $sSql = "   SELECT      Urgent
                FROM        Contracts
                WHERE       ID = ". $nContractRefId ."
            ;";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $nUrgent);
    unset($db);

    return $nUrgent;
} // IsContractUrgent()


//---------------------------------------------------------------------------
//- Name        :   IsFinalInvoiceApproved                                  -
//- Descript    :   Approved Status der FinalInvoice aus DB lesen           -
//- Args        :   (int)  $nInvoiceId  - Final Invoice ID                  -
//- Ret-Values  :   (bool) true = Approved / false = Not approved           -
//- created     :   11.08.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function IsFinalInvoiceApproved($nInvoiceId)
{
    $sFiAppr = "";
    $sSql = "SELECT Approved FROM InvoiceFinal WHERE ID = ". $nInvoiceId ." LIMIT 1;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sFiAppr);
    unset($db);

    return 0 == 1 ? true : false;
} // IsFinalInvoiceApproved()


//---------------------------------------------------------------------------
//- Name        :   IsFinalInvoiceLocked                                    -
//- Descript    :   Lock Status der FinalInvoice aus DB lesen               -
//- Args        :   (int)    $nFinalInvoiceId   - Final Invoice ID          -
//- Ret-Values  :   (string) $sFiLock           - Lock Status aus Final Inv.-
//- created     :    4.11.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function IsFinalInvoiceLocked($nFinalInvoiceId)
{
    $sFiLock = "";
    $sSql = "SELECT Locked FROM InvoiceFinal WHERE ID = ". $nFinalInvoiceId ." LIMIT 1;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sFiLock);
    unset($db);

    return $sFiLock;
} // IsFinalInvoiceLocked()


//---------------------------------------------------------------------------
//- Name        :   IsNewSeen                                               -
//- Descript    :   pruefen, ob diese News bereits gelesen wurde            -
//- Args        :   (int)    $nUID          - User ID                       -
//-                 (int)    $nRoleID       - Role                          -
//-                 (int)    $nKatId        - Kategorie ID                  -
//-                 (array)  $aNewsEntry    - News Array                    -
//- Ret-Values  :   (bool)   $bSeen         - true = gelesen                -
//- created     :   10.01.2018 - B. Fischer                                 -
//- change      :   12.01.2018 - B. Fischer                                 -
//-                     - Auf UserID mit pruefen                            -
//---------------------------------------------------------------------------

function IsNewSeen($nUID, $nRoleID, $nKatId, $aNewsEntry)
{
    $bSeen = null;
    $sWhereAdd = empty($aNewsEntry['ClientID']) ? " AND ClientID IS NULL " : " AND ClientID = ". $aNewsEntry['ClientID'] ." ";

    $sSql = "   SELECT      ID
                FROM        NewsSeen
                WHERE       NewsID = ". $aNewsEntry['ID'] ."
                            ". $sWhereAdd ."
                            AND UserID = ". $nUID ."
                            AND SeenDate IS NOT NULL
            ;";
    //ProtocN("Menu: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db = new db();                                                 // Neues DB Object
    $aDbResult  = $db->execute($sSql);                              // Query

    if ($db->num_rows() > 0)                                        // Passenden Datenbankeintrag gefunden
        $bSeen = true;
    unset($db);                                                     // DB Object zerstoeren

    return $bSeen;
} // IsNewSeen()


//---------------------------------------------------------------------------
//- Name        :   IsValidDateTime                                         -
//- Descript    :   Pruefen, ob Datum + Uhrzeit ein gueltiges Format und    -
//-                     einem echten Datum / echter Uhrzeit entsprechen     -
//-                                                                         -
//- Beispiel    :   $sDate "29.02.2013" + $sTime "10:00"    liefert false   -
//-                 $sDate "28.02.2013"                     liefert true    -
//-                                                                         -
//- Args        :   (string) $sDate     - Datum String                      -
//-                 (string( $sTime     - Zeit String                       -
//- Ret-Values  :   (bool)  true / false                                    -
//- created     :   15.01.2013 - B. Fischer                                 -
//- changes     :   29.04.2013 - B. Fischer                                 -
//-                     - Datum (Tag) immer zweistellig                     -
//---------------------------------------------------------------------------

function IsValidDateTime($sDate, $sTime)
{
    $sTag = substr((string) $sDate, 0, strpos((string) $sDate, '.'));

    if (strlen($sTag) == 1)                                         // Datum (Tag) muss zweistellig sein
        $sDate = "0".$sDate;                                        // wenn 1stellig, eine 0 vorsetzen

    if ($sTime == "")                                               // Zeit leer (muss vorhanden sein)
        $sTime = "00:00:00";                                        // Default auf 0 setzen

    if (strlen((string) $sTime) == 5)                                        // Wenn Zeit nur Std + Min
        $sTime .= ":00";                                            // Sekunden 0 zufuegen

    $sDateTime = $sDate."-".$sTime;                                 // Datumstring zusammensetzen
    $sDateTime = str_replace('-', ' ', $sDateTime);                 // - gegen Blank tauschen
    $sDateTime = str_replace('/', ' ', $sDateTime);                 // / gegen Blank tauschen
    $sDateTime = str_replace(':', ' ', $sDateTime);                 // : gegen Blank tauschen
    $sDateTime = str_replace('.', ' ', $sDateTime);                 // . gegen Blank tauschen

    if (preg_match("/^(\d{2}) (\d{2}) (\d{4}) ([01][0-9]|2[0-3]) ([0-5][0-9]) ([0-5][0-9])$/", $sDateTime, $sMatches))
    {
        if (checkdate($sMatches[2], $sMatches[1], $sMatches[3]))
            return true;
    }

    return false;
} // IsValidDateTime()


//---------------------------------------------------------------------------
//- Name        :   IsWithoutPmsc                                           -
//- Descript    :   Pruefen, ob ein Reeder Contracte mit/ohne PMSC          -
//-                     anlegen/bearbeiten darf                             -
//- Args        :   (string) $sRoleID           - Role                      -
//-                 (int)    $nReederID         - Reeder ID                 -
//-                 (int)    $nContractRefId    - Contract ID               -
//-                 (int)    $nList             - Listenart                 -
//-                 (int)    $nCoId             - Contract ID               -
//- Ret-Values  :   (int)    $nCtrWithoutPmsc   - Berechtigung (1 / 0)      -
//- created     :   24.01.2018 - B. Fischer                                 -
//- changes     :   25.01.2018 - B. Fischer                                 -
//-                     - $nContractRefId zugefuegt                         -
//-                  2.03.2018 - B. Fischer                                 -
//-                     - $nList + $nCoId zugefuegt                         -
//---------------------------------------------------------------------------

function IsWithoutPmsc($sRoleID, $nReederID, $nContractRefId = 0, $nList = 0, $nCoId = 0)
{
    $nCtrWithoutPmsc = 0;
    $sSql = "";

    $sTable         = $nList == TMP_CONTRACTS ? "TmpContracts" : "Contracts";
    $nContractRefId = $nList == TMP_CONTRACTS ? $nCoId : $nContractRefId;

    if ($nContractRefId > 0)                                        // Flag aus Contract lesen
    {
        $sSql   = " SELECT  CtrWithoutPmsc
                    FROM    ". $sTable ."
                    WHERE   ID = ". $nContractRefId ."
                ;";
    }
    else                                                            // Flag aus lov_client lesen
    {
        if (($sRoleID == CLIENT_MRQ) ||
            ($sRoleID == CLIENT_REEDER))
        {
            $sSql   = " SELECT  WithoutPmsc
                        FROM    lov_clients
                        WHERE   ID = ". $nReederID ."
                    ;";
        }
    }
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($sSql != "")                                                // Query vorhanden ?
    {
        $db      = new db();                                        // Neues DB Object
        $aDbData = $db->GetSqlValue($sSql, $nCtrWithoutPmsc);       // Query
        unset($db);                                                 // DB Object zerstoeren
    }

    return (int) $nCtrWithoutPmsc;                                      // Zurueck mit Value
} // IsWithoutPmsc()


//---------------------------------------------------------------------------------------
//- Name        :   MakeDropdownBox                                                     -
//- Descript    :   Erzeugen einer Dropdownbox                                          -
//- Args        :   (string) $sSelectboxId       - Selectbox Name / ID                  -
//-                 (array)  $aSelect            - Array mit Selectwerten               -
//-                 (string) $sSelectOptionValue - (optional) Arraywert fuer Value      -
//-                                                     Wird hier kein Wert uebergeben, -
//-                                                     dann wird der Listenindex       -
//-                                                     angenommen.                     -
//-                 (string) $sSelectOptionName  - (optional) Arraywert in Boxanzeige   -
//-                 (int)    $nSelected          - (optional) Vorbelegung Indizes       -
//-                 (bool)   $bLeerOption        - (optional) Leere Option true/false   -
//-                 (string) $sLabel             - (optional) Beschriftung              -
//-                 (string) $sClass             - (optional) CSS Class                 -
//-                 (int)    $nColspan           - (optional) Tabellenspalten           -
//-                 (bool)   $bAutoselect        - (optional) Autom. Select return      -
//-                 (int)    $nMenuId            - (optional) Menue ID fuer Autoselect  -
//- Ret-Values  :   keine (void)                                                        -
//- created     :    3.01.2018 - B. Fischer                                             -
//- change      :                                                                       -
//---------------------------------------------------------------------------------------

function MakeDropdownBox($sSelectboxId, $aSelect, $sSelectOptionValue = "", $sSelectOptionName = "", $nSelected = 1, $bLeerOption = false, $sLabel = "", $sClass = "", $nColspan = 1, $bAutoselect = false,  $sAutoselectUrl = "", $nMenuID = "")
{
    $nTabIndex = null;
    $sClass != "" ? $sClass = "class='".$sClass."'" : $sClass = "";
    echo "<td ". $sClass ." colspan=". $nColspan ."> $sLabel \n";

    if ($bAutoselect == false)
        echo "<SELECT ". $sClass ." tabindex='". ++$nTabIndex ."' name='". $sSelectboxId ."' id='". $sSelectboxId ."'>\n";
    else
        echo "<SELECT ". $sClass ." tabindex='". ++$nTabIndex ."' name='". $sSelectboxId ."' id='". $sSelectboxId ."' onChange=\"self.location='". $sAutoselectUrl ."?B=". $nMenuID ."&p=' + this.options[this.selectedIndex].value; return true;\">\n";

    if ($bLeerOption == true)
        echo "<OPTION value=0>&nbsp;</OPTION>\n";

    if (is_array($aSelect))
    {
        foreach ($aSelect AS $nSelectKey => $sSelect)
        {
            $sSelectOptionValue != "" ? $nKey = $sSelect[$sSelectOptionValue] : $nKey = $nSelectKey;
            $nSelected == $nKey ? $sSelected = " selected" : $sSelected = "";
            echo "<OPTION value='". $nKey ."' ". $sSelected ."> ". $sSelect[$sSelectOptionName] ."</OPTION>\n";
        } // foreach
    }

    echo "</select>\n";
    echo "</td>\n";
} // MakeDropdownBox()


//---------------------------------------------------------------------------
//- Name        :   MakeStdMinString                                        -
//- Descript    :   Stunden : Minuten String (mit Doppelpunkt als Trenn-    -
//-                     zeichen aus uebergebener Dezimaler Zeit erstellen   -
//- Args        :   (int)   $nDezTime   - Zeit in Dezimalform               -
//- Ret-Values  :   (array) $aStdMin    - Std:Min String                    -
//- created     :   13.08.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function MakeStdMinString($nDezTime)
{
    $aStdMin = [];
    $aStdMin['Std'] = (int)$nDezTime;
    $nStandByMin = fmod($nDezTime, 1);
    $aStdMin['Min'] = sprintf("%1.0f", ($nStandByMin * 60));

    return $aStdMin;
} // MakeStdMinString()


//---------------------------------------------------------------------------
//- Name        :   MarkUserMessageAsRead                                   -
//- Descript    :   Deaktivieren des Status der User Message                -
//- Args        :   (int)  $nMsgId  - Message ID                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   10.10.2011 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function MarkUserMessageAsRead($nMsgId)
{
    $sSql = "UPDATE UserMsg SET Status = 0, GelesenAm = CURRENT_TIMESTAMP WHERE MsgID = ". $nMsgId .";";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $dummy = $db->execute($sSql);
    unset($db);

    WriteStProt("UserMsg: ". $nMsgId ." gelesen am ". date('d.m.Y - H:i'));
} // MarkUserMessageAsRead();


//---------------------------------------------------------------------------
//- Name        :   PrintDiv                                                -
//- Descript    :   Diverse PDF Druck Funktionen                            -
//- Args        :   (string)  $sDocArt      - Druck Dokument                -
//-                 (array)   $aArg         - Argumenten Array              -
//-                 (bool)    $bTmpFlag     - Speichern der PDF Datei       -
//- Ret-Values  :   keine (void)                                            -
//- created     :   29.10.2013 - B. Fischer                                 -
//- change      :    8.11.2013 - B. Fischer                                 -
//-                     - case EmptyTimeSheet  zugefuegt                    -
//-                 12.11.2013 - B. Fischer                                 -
//-                     - $aArg + $bTmpFlag zugefuegt                       -
//---------------------------------------------------------------------------

function PrintDiv($sDocArt, $aArg = [], $bTmpFlag = false)
{
    switch ($sDocArt)
    {
        case 'EmptyTimeSheet':
            $pdf = new PDF();
            PrintEmptyTimeSheet($pdf, $aArg);
            zeigeDBPdf($pdf, "", 0, "Blank time sheet");
            break;

        case 'TimeSheet':
            $pdf = new PDF();
            PrintTimeSheet($pdf, $aArg);

            if ($bTmpFlag == true)
                zeigeDBPdf($pdf, "", $aArg['nContractRefId'], "Time sheet", true);
            else
                zeigeDBPdf($pdf, "", 0, "Time sheet");

            break;

        default:
            break;
    } // switch
} // PrintDiv()


//---------------------------------------------------------------------------
//- Name        :   RemoveSingleQuotation                                   -
//- Descript    :   Loeschen des ' Zeichens                                 -
//-                                                                         -
//- Beispiel    :   $sMyString = "Miller's"                                 -
//-                 $sMyString = RemoveSingleQuotation($sMyString);         -
//-                 Ergebnis = Inhalt von $sMyString ist Millers            -
//-                                                                         -
//- Args        :   (string) $sMyString     - String                        -
//- Ret-Values  :   (string) $sMyString     - Maskierter String             -
//- created     :   24.03.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function RemoveSingleQuotation($sVar)
{
    return str_replace("'", "", (string) $sVar);
} // RemoveSingleQuotation()


//---------------------------------------------------------------------------
//- Name        :   RoleId2Text                                             -
//- Descript    :   Umwandeln der RoleID ABC in Klartext                    -
//- Args        :   (string/char)   $sRole      - Role ID                   -
//-                 (bool)          $bInclMrq   - true gibt MRQ / false ''  -
//- Ret-Values  :   (string)    - User role as text                         -
//- created     :   ?          - A. Bruckhardt                              -
//- change      :                                                           -
//---------------------------------------------------------------------------

function RoleId2Text($sRole, $bInclMrq = true)
{
    switch ($sRole)
    {
        case CLIENT_PMSC:
            return 'PMSC';

        case CLIENT_REEDER:
            return 'ship manager';

        case CLIENT_BROKER:
            return 'broker';

        case CLIENT_LOGISTIC:
            return 'logistic';
    } // switch

    if ($bInclMrq == false)
        return '';
    else
        return 'MRQ';
} // RoleId2Text


//---------------------------------------------------------------------------
//- Name        :   SaltPassword                                            -
//- Descript    :   Verschluesseln von Passworten                           -
//- Args        :   (string) $sPassword     - Password                      -
//-                 (int)    $nSalt         - Salt Schluessel               -
//- Ret-Values  :   (string)                - Verschluesseltes Password     -
//- created     :   21.01.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SaltPassword($sPassword, $nSalt)
{
     return hash('sha256', $sPassword . $nSalt);
} //SaltPassword()


//---------------------------------------------------------------------------
//- Name        :   SecureInput                                             -
//- Descript    :   Entfernen aller Sonderzeichen und Tags aus dem          -
//-                     per HTML eingegeben String, um Manipulationen       -
//-                     wie z.B. Ausfuehren von eingegebenen Script in den  -
//-                     Feldern zu unterbinden                              -
//- Args        :   (string)  $sPostVar     - Post Variable                 -
//- Ret-Values  :   (string)  gereinigte Eingabe                            -
//- created     :   19.11.2010 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SecureInput($sPostVar)
{
    $result = stripslashes((string) $sPostVar);
    $result = strip_tags($result);
    $result = str_replace("'", "\'", $result);
    return $result;
} // SecureInput()


//---------------------------------------------------------------------------
//- Name        :   SelectPaymentDue                                        -
//- Descript    :   Zahlungsziel selektieren                                -
//- Args        :   (string) $sPaymentDue       - Zahlungsziel              -
//- Ret-Values  :   keine (void)                                            -
//- created     :   22.10.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectPaymentDue($sPaymentDue)
{
    $aDues = ['', '21 days', 'at once'];
    echo "<TD colspan='7' class='norm_text ohne_rahmen'>\n";
    echo "<SELECT class='width_110px' name='PaymentDue' id='PaymentDue'>\n";

    foreach ($aDues AS $nDuesKey => $aDuesEntry)
    {
        $sSelect = $sPaymentDue == $aDuesEntry ? 'selected' : '';
        echo "<OPTION value='". $aDuesEntry ."' ". $sSelect .">$aDuesEntry</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectPaymentDue()


//---------------------------------------------------------------------------
//- Name        :   SelectTaxExemption                                      -
//- Descript    :   Html Dropdownbox fuer Tax Exemption                     -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   27.07.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectTaxExemption(&$nTabIndex, $sExemption)
{
    $aTaxExemption = ['', 'Free of Tax'];  //, 'Tax applicable');
    echo "<TD class='ohne_rahmen'> <SELECT name='TaxExemption' id='TaxExemption' tabindex='". ++$nTabIndex ."' onChange=\"javascript:CheckTax(this);\">\n";

    foreach ($aTaxExemption AS $nKey => $aTaxExemptionEntry)
    {
        $aTaxExemptionEntry == $sExemption ? $sSel = "selected" : $sSel = "";

        echo "<OPTION value='". $aTaxExemptionEntry ."' ". $sSel ."> ". $aTaxExemptionEntry ." </OPTION>\n";
    } // foreach

    echo "</SELECT></TD>\n";
} // SelectTaxExemption()


//---------------------------------------------------------------------------
//- Name        :   SendContractInfoMail                                    -
//- Descript    :   Sendet eine Contract Info Mail                          -
//- Args        :   (string) $sMailTyp      - Mailtyp                       -
//-                 (int)    $nContrRefId   - Contract DB ID                -
//-                 (string) $sCoId         - Contract ID                   -
//-                 (string) $sRoleID       - Role                          -
//-                 (int)    $nList         - Contract Typ                  -
//- Ret-Values  :   (string) $sMsg          - Mail Message                  -
//- created     :    8.05.2013 - B. Fischer                                 -
//- change      :   22.05.2013 - B. Fischer                                 -
//-                     - $bActivateTestEmail + $sTestEmailAddress zuge-    -
//-                         fuegt fuer Testmail Versandt                    -
//-                 10.07.2013 - B. Fischer                                 -
//-                     - Contract ID in Messagetext eingebunden            -
//-                 16.07.2013 - B. Fischer                                 -
//-                     - global $bSendMail (Konfig) zugefuegt              -
//-                 18.10.2013 - B. Fischer                                 -
//-                     - case "ProvisionalInvoice" zugefuegt               -
//-                 25.10.2013 - B. Fischer                                 -
//-                     - case "FinalInvoice" zugefuegt                     -
//-                 16.01.2014 - B. Fischer                                 -
//-                     - case "Declined by PMSC" zugefuegt                 -
//-                 20.11.2014 - B. Fischer                                 -
//-                     - $sMailOperations zugefuegt                        -
//-                  5.03.2015 - B. Fischer                                 -
//-                     - $nUrgent eingebunden                              -
//-                 29.10.2015 - B. Fischer                                 -
//-                     - case "Report" zugefuegt                           -
//---------------------------------------------------------------------------

function SendContractInfoMail($sMailTyp, $nContrRefId, $sCoId, $sRoleID, $nList = "", $sFlag = "", $sInfoText = "")
{
    $sMailText = null;
    global $bSqlExecAUS;                                            // DB Schreiben deaktiviert
    global $bSendMail;                                              // Mail versenden?
    global $sMailIntern1;                                           // Mail Intern 1
    global $sMailIntern2;                                           // Mail Intern 2
    global $sMailOperations;                                        // Mail Operations (Verteiler MRQ)
    global $bActivateTestEmail;                                     // Test Email Adresse aktivieren
    global $sTestEmailAddress;                                      // Test Email Adresse

    $sMailEmpfName   = "";
    $sMailEmpfaenger = "";
    $sMsg            = "";
    $nUrgent         = 0;                                           // Dringlichkeit default AUS
    $aMails          = [];

    if ($bSqlExecAUS == true)
        return $sMsg;

    if ($bSendMail == false)                                        // Mail deaktiviert
        printf("<h1> TESTMODUS ... Es wird keine eMail versandt </h1><br>\n");

    ProtocN("LIB - sMailTyp", $sMailTyp, false, __FUNCTION__, __LINE__, "test.log");

    switch ($sMailTyp)
    {
        case "ContractInfo":
            $sMailEmpfaenger = "";                                      // Empfaengerstring
            $nDefIdx         = 1;                                       // Default DB Index

            if (($nList == NEW_VOYAGE) ||                               // Neuer Contract
                ($nList == TMP_CONTRACTS))                              // Draft Contract
            {
                $aMails = GetMailEmpfaengerNeuerContract($nContrRefId); // Mail Empfaenger ermitteln
                $nUrgent = IsContractUrgent($nContrRefId);              // Als dringlich markiert ?

                foreach ($aMails AS $aMailsEntry)                       // alle Empfaenger
                {
                    if ($aMailsEntry['Email'] != "")
                        $sMailEmpfaenger .= $aMailsEntry['Email'].";";  // verketten
                } // foreach
                ProtocN("LIB - ContractInfo: NEW Transit nContrRefId", $nContrRefId, false, __FUNCTION__, __LINE__, "test.log");
            }
            else                                                        // Bestehender Contract wurde geaendert
            {
                $aMails          = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleID);
                $sMailEmpfaenger = $aMails[$nDefIdx]['Email1'];         // Empfaenger zuordnen
                $sMailEmpfName   = $aMails[$nDefIdx]['Name1'];          // Namen zuordnen
                ProtocN("LIB - ContractInfo: Bestehender Contract nContrRefId", $nContrRefId, false, __FUNCTION__, __LINE__, "test.log");
                ProtocN("LIB - ContractInfo: Bestehender Contract sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, "test.log");
            }

            $sMailText = "Contract: (". $sCoId .") - Please check your MRQ Web System, there is a new message for you!";
            ProtocN("LIB - ContractInfo: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
            break;

        case "ContractLockInfo":
            $aMails = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleID);

            foreach ($aMails AS $aMailsEntry)                           // alle Empfaenger
            {
                $sMailEmpfaenger .= $aMailsEntry['Email1'].";".$aMailsEntry['Email2'].";";  // verketten
            } // foreach

            $sMailEmpfaenger .= $sMailIntern1.";".$sMailIntern2.";";    // Intern anhaengen

            switch ($sFlag)
            {
                case "StandBy":
                    $sMailText = "Contract: (". $sCoId .") - ".$sInfoText;
                    break;

                case "OnBoard":
                    $sMailText = "Contract: (". $sCoId .") - ".$sInfoText;
                    break;

                case "StandByFail":
                    $sMailText = "Contract: (". $sCoId .") - Statement Standby times are differend. Please check and correct!";
                    break;

                case "OnBoardFail":
                    $sMailText = "Contract: (". $sCoId .") - Statement On Board times are differend. Please check and correct!";
                    break;
            } // switch
            ProtocN("LIB - ContractLockInfo: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
            break;

        case "ProvisionalInvoice":
            $aMails = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleID);

            foreach ($aMails AS $aMailsEntry)                           // alle Empfaenger
            {
                $sMailEmpfaenger .= $aMailsEntry['Email1'].";".$aMailsEntry['Email2'].";";  // verketten
            } // foreach

            $sMailText = "Contract: (". $sCoId .") - Please check your invoices!";

            ProtocN("LIB - ProvisionalInvoice: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
            break;

        case "FinalInvoice":
            $aMails = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleID);

            foreach ($aMails AS $aMailsEntry)                           // alle Empfaenger
            {
                $sMailEmpfaenger .= $aMailsEntry['Email1'].";".$aMailsEntry['Email2'].";";  // verketten
            } // foreach

            $sMailText = "Contract: (". $sCoId .") - Please check your invoices!";

            ProtocN("LIB - FinalInvoice: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
            break;

        default:
            break;
    } // switch

    if ($sMailOperations != "")                                     // Wenn Mail Adr Operations vorhanden
    {
        if ($sMailEmpfaenger != "")                                 // Bereits Empfaenger eingetragen
            $sMailEmpfaenger .= ";";                                // ; anhaengen

        $sMailEmpfaenger .= $sMailOperations.";";                   // Operations anhaengen
    }

    ProtocN("LIB - vor PostMail: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");

    if ($sMailEmpfaenger != "")
    {
        $sText = "Mail send to: ". $sMailEmpfName ." - ". $sMailEmpfaenger ."";
        $sSubject = "Contract Information";                         // Betreff festlegen
        $nUrgent == 1 ? $sSubject = "--URGENT-- ".$sSubject : "";   // Urgent in Subject

        if ($bSendMail == true)                                     // Mail versenden
            $sMsg = PostMail($sMailEmpfaenger, "", "", $sSubject, $sMailText, $nContrRefId, "CI");
        else
            echo "<script type='text/javascript'> alert('TEST: NO eMail SEND to ". $sMailEmpfaenger ." with Subject=". $sSubject ." AND Text=". $sMailText ."'); </script>";

        if (($bSendMail == true) && ($bActivateTestEmail == 1))
            echo "<script type='text/javascript'> alert('eMail Testmode: Send Mail to ". $sTestEmailAddress ." instead ". $sText ."'); </script>";
        else
            echo "<script type='text/javascript'> alert('". $sText ."'); </script>";
    }
    else
        $sMsg = "ERROR - Found no Mail receiver!";


    return $sMsg;
} // SendContractInfoMail()


//---------------------------------------------------------------------------
//- Name        :   SendEmailAlert                                          -
//- Descript    :   Sendet ein Mail Alert                                   -
//- Args        :   (int)    $nMailId       - MailId (DB ID)                -
//-                 (int)    $nContrRefId   - Contract DB ID                -
//-                 (int)    $nList         - Listen Art                    -
//-                 (string) $sRoleID       - Role                          -
//-                 (string) $sAusFunktion  - Aufrufende Funktion (debug)   -
//-                 (int)    $nAusZeile     - Aufrufende Zeile (debug)      -
//-                 (array)  $aAddArgs      - zusaetzliche Argumente        -
//- Ret-Values  :   (string) $sMsg          - Mail Message                  -
//- created     :    7.07.2015 - B. Fischer                                 -
//- change      :   10.08.2015 - B. Fischer                                 -
//-                     - $aAddArgs zugefuegt                               -
//-                 11.08.2015 - B. Fischer                                 -
//-                     - case "NewFinalInvoice" aufgebaut                  -
//-                 19.08.2015 - B. Fischer                                 -
//-                     - case "Reminder" zugefuegt                         -
//-                  7.09.2015 - B. Fischer                                 -
//-                     - GetInternalRefNoByContractDbId() eingebunden      -
//-                     - GetMailEmpfaengerInvoice() eingebunden            -
//-                 14.09.2015 - B. Fischer                                 -
//-                     - case TransitIn - Empfaenger ueber BCC             -
//-                     - case DeclinedBySm - Empfaenger ueber BCC          -
//-                 24.09.2015 - B. Fischer                                 -
//-                     - case "WithdrawnBySm" zugefuegt                    -
//-                 30.09.2015 - B. Fischer                                 -
//-                     - in case "DeclinedBySm" wird SsRoleId fuer Info    -
//-                         benutzt                                         -
//-                  5.03.2016 - B. Fischer                                 -
//-                     - sMyRoldId in Case NewRemark eingefuegt            -
//-                 15.11.2016 - B. Fischer                                 -
//-                     - case "ConcludeBySm" (5) eigenen Text eingebunden  -
//-                 26.01.2017 - B. Fischer                                 -
//-                     - NewFinalInvoice (9) Vesselname an Betreff gehaengt-
//-                     - Reminder (12) Vesselname an Betreff gehaengt      -
//-                 26.07.2017 - B. Fischer                                 -
//-                     - case NewRemarkMRQ (15) zugefuegt                  -
//-                  6.10.2017 - B. Fischer                                 -
//-                     - Remarktext in NewRemark eingebunden               -
//-                  5.01.2018 - B. Fischer                                 -
//-                     - Double2SingleQuotation() eingebunden              -
//-                  8.01.2018 - B. Fischer                                 -
//-                     - Reminder(12) - Mail an alle beteiligten           -
//-                  7.05.2018 - B. Fischer                                 -
//-                     - GuardconB3Change(16) zugefuegt                    -
//-                 16.05.2018 - B. Fischer                                 -
//-                     - Reminder alle Adressen in BCC nur MRQ in Empf.    -
//-                 27.09.2018 - B. Fischer                                 -
//-                     - InvoiceCorrection (17) zugefuegt                  -
//-                 11.12.2018 - B. Fischer                                 -
//-                     - InvoiceCorrection + NewFinalInvoice mit Bank Info -
//-                         als Attachment                                  -
//-                 17.04.2019 - B. Fischer                                 -
//-                     - case "ProposalIn" Mailtext erweitert              -
//-                 29.04.2019 - B. Fischer                                 -
//-                     - case "NewRemark" MRQ sendet an 2 eMail Empfaenger -
//-                  2.05.2019 - B. Fischer                                 -
//-                     - AddAlertEmailCopyTo() eingebunden                 -
//-                 11.11.2019 - B. Fischer                                 -
//-                     - $sMailPcaspCheck zugefuegt                        -
//-                     - case "PcaspCheckUrgentMail" (18) zugefuegt        -
//-                 10.02.2020 - B. Fischer                                 -
//-                     - case "InvoiceChange" (19) zugefuegt               -
//---------------------------------------------------------------------------

function SendEmailAlert($nMailId, $nContrRefId = 0, $nList = "", $sRoleId = "", $sAusFunktion = "", $nAusZeile = 0, $aAddArgs = [])
{
    global $bSqlExecAUS;                                            // DB Schreiben deaktiviert
    global $bSendMail;                                              // Mail versenden?
    global $sMailIntern1;                                           // Mail Intern 1
    global $sMailIntern2;                                           // Mail Intern 2
    global $sMailOperations;                                        // Mail Operations (Verteiler MRQ)
    global $sMailBookkeeping;                                       // Mail Buchhaltung
    global $bActivateTestEmail;                                     // Test Email Adresse aktivieren
    global $sTestEmailAddress;                                      // Test Email Adresse
    global $sMailPcaspCheck;                                        // PCASP Check Urgent mail

    $sMailEmpfName  = "";                                           // Mail Empfaenger Name
    $sMailEmpfAdr   = "";                                           // Mail Empfaenger Adresse
    $sBccEmpfAdr    = "";                                           // Mail BCC Empfaenger Adresse
    $sMailText      = "";                                           // Mail Text
    $sIntRefText    = "";                                           // Interne Reference No
    $sMsg           = "";                                           // Fehlertext
    $sPath          = "";                                           // Pfad (Attachment)
    $sFileName      = "";                                           // Attachment
    $nUrgent        = 0;                                            // Dringlichkeit default AUS
    $nDefIdx        = 1;                                            // Default DB Index
    $aMails         = [];                                      // Buffer fuer Maildaten
    $bProtModus     = true;                                         // Protokollmodus
    $bDbProtoc      = true;                                         // In Datenbank protokollieren
    $sAbsTyp        = "CI";                                         // Absender Type
    $sSubject       = "";                                           // eMail Betreff

//$bSendMail = 0;

    if ($bSendMail == 0)                                            // Mail deaktiviert
        printf("<h1> TESTMODUS ... Es wird keine eMail versandt </h1><br>\n");

    $aMailData = GetEmailDataById($nMailId);                        // Maildaten aus DB lesen

    if ($bProtModus == true)
    {
        ProtocN("LIB: A -------------------------------------->", "",                   false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: sAusFunktion", $sAusFunktion,                     false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: nAusZeile",    $nAusZeile,                        false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: nMailId",      $nMailId,                          false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: sMailTyp",     $aMailData[$nDefIdx]['Mailtyp'],   false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: nContrRefId",  $nContrRefId,                      false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: sRoleId",      $sRoleId,                          false, __FUNCTION__, __LINE__, "mail.log");
    }

    switch ($aMailData[$nDefIdx]['Mailtyp'])
    {
        case "TransitIn":                                           // DB ID 1 = New Transit
            $aMails = GetMailEmpfaengerNeuerContract($nContrRefId); // Mail Empfaenger ermitteln

            $sContractId = GetContractIdByContractDbId($nContrRefId);   // Contract Id ermitteln
            $sVesselname = GetShipnameByContractId($nContrRefId);       // Vessel Name ermitteln
            $sIntRefNo   = GetInternalRefNoByContractDbId($nContrRefId);    // Interne Referenz No
            $nUrgent     = IsContractUrgent($nContrRefId);              // Als dringlich markiert ?

            foreach ($aMails AS $aMailsEntry)                       // alle Empfaenger
            {
                if ($aMailsEntry['Email'] != "")
                    $sBccEmpfAdr .= $aMailsEntry['Email'].";";      // verketten
            } // foreach

            $sBccEmpfAdr = AddAlertEmailCopyTo($sBccEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sBccEmpfAdr = DeleteDoubleEmailAdr($sBccEmpfAdr);              // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText  = $aMailData[$nDefIdx]['Text'];             // Text anhaengen
            $sMailText  .= "\n\n Contract: ". $sVesselname ." ". $sIntRefText ."\n";    // Text erweitern (Schiffsname)
            $sSubject   = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;           // Betreff festlegen
            $sAbsTyp    = "CI";                                     // Absender Type
            break;

        case "ProposalIn":                                          // DB ID 2 = Proposal
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, CLIENT_PMSC);
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                  // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                   // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);              // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText  = $aMailData[$nDefIdx]['Text'];             // Text uebernehmen
            $sMailText  .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText; // Text erweitern
            $sMailText  .= "\n\n ". $aAddArgs['RemText'] ."\n";     // Text erweitern
            $sSubject   = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;                               // Betreff festlegen
            $sAbsTyp    = "CI";                                     // Absender Type
            break;

        case "EtaUpdate":                                           // DB ID 3 = Eta Update
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, CLIENT_REEDER);
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                  // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                   // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);              // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText      = $aMailData[$nDefIdx]['Text'];                 // Text uebernehmen
            $sMailText      .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern
            $sAbsTyp        = "CI";                                         // Absender Type
            break;

        case "NewRemark":                                           // DB ID 4 = New Remark
            $sMyRoldId      = $sRoleId == CLIENT_MRQ ? "all" : $sRoleId;    // SO + Pmsc Mail Adr ermitteln
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, $sMyRoldId);
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                  // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                   // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen

            if ($aMails[$nDefIdx]['Email2'] != "")                          // Existiert 2te eMail Adresse ?
            {
                if (($nPos = strrpos((string) $sMailEmpfAdr, ';', -1)) != (strlen((string) $sMailEmpfAdr) - 1))   // Letztes Zeichen kein ;
                    $sMailEmpfAdr .= ";";                                                       // ; anhaengen

                $sMailEmpfAdr   .= $aMails[$nDefIdx]['Email2'];             // Empfaenger zuordnen
                $sMailEmpfName  .= " + ".$aMails[$nDefIdx]['Name2'];        // Namen zuordnen
            }

            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);  // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText  = $aMailData[$nDefIdx]['Text'];             // Text uebernehmen
            $sMailText  .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern
            $sMailText  .= "\n". $aAddArgs['RemText'] ."\n";        // Remark Text anfuegen
            $sMailText  = Double2SingleQuotation($sMailText);
            $sSubject   = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;                               // Betreff festlegen
            $sAbsTyp    = "CI";                                     // Absender Type
            break;

        case "ConcludeBySm":                                        // DB ID 5 = Concluded by SM
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, CLIENT_REEDER);
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                  // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                   // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);          // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                           // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText = "  Congratulations on winning this contract, please now conclude from your side as soon as possible.

                            URGENT To remain highly transparent and also compliant with industry standards and contracts please complete the following As Soon As Possible:
                            Upload Weapons list for this transit into the transit folder accompanied by
                            1. Purchase documentation
                            2. EUC/Export Licence
                            3. Any licencing documentation e.g. OGTCL
                            Once a team has been allocated please feed them into the OCTOPUS transit folder and also print, stamp and sign Guardcon then scan an initialled copy into the transit folder.

                            Kind regards

                            Your OCTOPUS team
                        ";

            $sMailText      .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern
            $sAbsTyp        = "CI";                                         // Absender Type
            break;

        case "ConcludeByPmsc":                                      // DB ID 6 = Concluded by PMSC
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, CLIENT_PMSC);
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                  // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                   // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);          // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText      = $aMailData[$nDefIdx]['Text'];                 // Text uebernehmen
            $sMailText      .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern
            $sAbsTyp        = "CI";                                         // Absender Type
            break;

        case "DeclinedByPmsc":                                      // DB ID 7 = Declined by PMSC
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, CLIENT_PMSC);
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                  // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                   // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);  // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText      = $aMailData[$nDefIdx]['Text'];         // Text uebernehmen
            $sMailText      .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern
            $sAbsTyp        = "CI";                                 // Absender Type
            break;

        case "DeclinedBySm":                                        // DB ID 8 = Declined by SM
            $aMails = [];                                      // Neues Mail Array anlegen
            $sBccEmpfAdr = "";                                      // BCC Empfaengerliste loeschen

            if ($sRoleId == "all")
                $aMails = GetMailEmpfaengerNeuerContract($nContrRefId, true, false); // Mail Empfaenger ermitteln alle ausser eigene ID
            else
                $aMails = GetMailEmpfaengerNeuerContract($nContrRefId, false, true); // Mail Empfaenger ermitteln nur eigene ID

            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No

            if ((is_countable($aMails) ? count($aMails) : 0) > 0)                                 // Empfaenger vorhanden ?
            {
                foreach ($aMails AS $aMailsEntry)                       // alle Empfaenger
                {
                    if ($aMailsEntry['Email'] != "")
                        $sBccEmpfAdr .= $aMailsEntry['Email'].";";      // verketten
                } // foreach
            }

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText = $aMailData[$nDefIdx]['Text'];              // Text anhaengen
            $sMailText  .= "\n\n Contract: ". $sVesselname ." ". $sIntRefText ."\n";    // Text erweitern (Schiffsname)
            $sAbsTyp        = "CI";                                 // Absender Type
            break;

        case "NewFinalInvoice":                                     // DB ID  9 = New Final Invoice
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No

            if ($sRoleId != CLIENT_MRQ)                             // SO + Pmsc Mail Adr ermitteln
            {
                $aMails         = GetMailEmpfaengerInvoice($nContrRefId, $sRoleId);

                if ((is_countable($aMails) ? count($aMails) : 0) == 0)
                    $aMails     = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleId);

                $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];      // Empfaenger zuordnen
                $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];       // Namen zuordnen
            }
            else                                                    // MRQ nur Operation + Bookkeeping
            {
                $sMailEmpfAdr   = "";                               // Empfaenger zuordnen
                $sMailEmpfName  = "intern";                         // Namen zuordnen
            }

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText = $aMailData[$nDefIdx]['Text'];          // Text uebernehmen
            $sMailText .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";    // Text erweitern
            $sSubject  = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;                                // Betreff festlegen

            $sMailEmpfAdr = trim((string) $sMailEmpfAdr);                    // Fuehrende und Folgende Blanks entfernen

            if ($sMailBookkeeping != "")                            // Buchhaltungsadresse vorhanden?
            {
                if ($sMailEmpfAdr != "")                            // Bereits Empfaenger eingetragen
                {
                    if (($nPos = strrpos($sMailEmpfAdr, ';', -1)) == (strlen($sMailEmpfAdr) - 1))
                        $sMailEmpfAdr = substr_replace($sMailEmpfAdr, "", -1);  // letztes ; entfernen

                    $sMailEmpfAdr .= ';'.$sMailBookkeeping.";";     // Buchhaltung anhaengen
                }
                else
                    $sMailEmpfAdr = $sMailBookkeeping.";";          // Buchhaltung anhaengen
            }

            $sInvAddPath    = "Documents/div/";             // Path
            $sInvAddFile    = "zahlungseingaenge_usd.pdf";  // Info File an jede Invoice
            $aAddArgs['Attachment'][]   = $sInvAddPath.'/'.$sInvAddFile;
            $sAbsTyp        = "CI";                                 // Absender Type
            break;

        case "NewCreditNote":                                       // DB ID 10 = Todo
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No

            if ($sRoleId != CLIENT_MRQ)                             // SO + Pmsc Mail Adr ermitteln
            {
                $aMails         = GetMailEmpfaengerInvoice($nContrRefId, $sRoleId);

                if ((is_countable($aMails) ? count($aMails) : 0) == 0)
                    $aMails     = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleId);

                $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];      // Empfaenger zuordnen
                $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];       // Namen zuordnen
            }
            else                                                    // MRQ nur Operation + Bookkeeping
            {
                $sMailEmpfAdr   = "";                               // Empfaenger zuordnen
                $sMailEmpfName  = "intern";                         // Namen zuordnen
            }

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText      = $aMailData[$nDefIdx]['Text'];         // Text uebernehmen
            $sMailText      .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern

            $sMailEmpfAdr = trim((string) $sMailEmpfAdr);                    // Fuehrende und Folgende Blanks entfernen

            if ($sMailBookkeeping != "")                            // Buchhaltungsadresse vorhanden?
            {
                if ($sMailEmpfAdr != "")                            // Bereits Empfaenger eingetragen
                {
                    if (($nPos = strrpos($sMailEmpfAdr, ';', -1)) == (strlen($sMailEmpfAdr) - 1))
                        $sMailEmpfAdr = substr_replace($sMailEmpfAdr, "", -1);  // letztes ; entfernen

                    $sMailEmpfAdr .= ';'.$sMailBookkeeping.";";     // Buchhaltung anhaengen
                }
                else
                    $sMailEmpfAdr = $sMailBookkeeping.";";          // Buchhaltung anhaengen
            }

            $sAbsTyp        = "CI";                                 // Absender Type
            break;

        case "OpClosed":                                            // DB ID 11 = Todo
            break;

        case "Reminder":                                            // DB ID  12 = Reminder
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No
            $sRoleId = "all";                                               // Mail an alle beteiligten

            if ($sRoleId != CLIENT_MRQ)                             // SO + Pmsc Mail Adr ermitteln
            {
                $aMails         = GetMailEmpfaengerInvoice($nContrRefId, $sRoleId);

                if ((is_countable($aMails) ? count($aMails) : 0) == 0)
                    $aMails     = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleId);

                $sBccEmpfAdr    = $aMails[$nDefIdx]['Email1'];      // Empfaenger zuordnen
                $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];       // Namen zuordnen

                if ($aMails[$nDefIdx]['Email1'][strlen((string) $aMails[$nDefIdx]['Email1']) - 1] == ';')    // letztes Zeichen ';'
                    $aMails[$nDefIdx]['Email1'] = substr_replace($aMails[$nDefIdx]['Email1'], "", -1);  // ';' entfernen

                $sBccEmpfAdr    .= '; '.$aMails[$nDefIdx]['Email2'];    // Empfaenger zuordnen
            }
            else                                                    // MRQ nur Operation + Bookkeeping
            {
                $sMailEmpfAdr   = "";                               // Empfaenger zuordnen
                $sMailEmpfName  = "intern";                         // Namen zuordnen
            }


            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText = $aMailData[$nDefIdx]['Text'];              // Text uebernehmen
            $sMailText .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";    // Text erweitern
            $sSubject  = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;                                // Betreff festlegen

            $sMailEmpfAdr   = trim($sMailEmpfAdr);                  // Fuehrende und Folgende Blanks entfernen
            $sAbsTyp        = "CI";                                 // Absender Type
            break;

        case "WithdrawnBySm":                                       // DB ID 13 = Withdrawn by SM
            $aMails = GetMailEmpfaengerNeuerContract($nContrRefId, false, false); // Mail Empfaenger ermitteln
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No

            foreach ($aMails AS $aMailsEntry)                       // alle Empfaenger
            {
                if ($aMailsEntry['Email'] != "")
                    $sBccEmpfAdr .= $aMailsEntry['Email'].";";      // verketten
            } // foreach

            $sBccEmpfAdr    = AddAlertEmailCopyTo($sBccEmpfAdr, $nContrRefId);  // Alert Copy Adr anhaengen
            $sBccEmpfAdr    = DeleteDoubleEmailAdr($sBccEmpfAdr);   // Doppelte Adressen entfernen

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText = $aMailData[$nDefIdx]['Text'];              // Text anhaengen
            $sMailText .= "\n\n Contract: ". $sVesselname ." ". $sIntRefText ."\n"; // Text erweitern (Schiffsname)
            $sSubject  = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;        // Betreff festlegen
            $sAbsTyp    = "CI";                                     // Absender Type
            break;

        case "Report":                                              // DB ID 14 = Report
            $sMailEmpfAdr   = ""; // "bf-reports@lampe-schwartze.de;";
            $sMailText      = $aMailData[$nDefIdx]['Text'];                 // Text
            $sMailText      .= "\n\n PCASP Report - ".date('d.m.Y')."\n";   // Text anhaengen
            $sAbsTyp        = "SYS";                                        // Absender Type
            $bDbProtoc      = false;                                        // Nicht protokolieren
            break;

        case "NewRemarkMRQ":                                        // DB ID 15 = New Remark (Nur MRQ)
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText  = $aMailData[$nDefIdx]['Text'];             // Text uebernehmen
            $sMailText  .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern
            $sMailText  .= "\n". $aAddArgs['RemText'] ."\n";        // Remark Text anfuegen
            $sSubject   = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;                               // Betreff festlegen
            $sAbsTyp    = "CI";                                     // Absender Type
            break;

        case "GuardconB3Change":                                    // DB ID 16 = GuardconB3Change
            $sMyRoldId      = $sRoleId == CLIENT_MRQ ? "all" : $sRoleId;        // SO + Pmsc Mail Adr ermitteln
            $aMails         = GetMailEmpfaengerBestehendenContract($nContrRefId, $sMyRoldId);
            $sVesselname    = GetShipnameByContractId($nContrRefId);            // Vessel Name ermitteln
            $sContractId    = GetContractIdByContractDbId($nContrRefId);        // Contract Id ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId);     // Interne Referenz No

            if ($sIntRefNo != "")                                               // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];                      // Empfaenger zuordnen
            $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];                       // Namen zuordnen
            $sMailEmpfAdr   = AddAlertEmailCopyTo($sMailEmpfAdr, $nContrRefId); // Alert Copy Adr anhaengen
            $sMailEmpfAdr   = DeleteDoubleEmailAdr($sMailEmpfAdr);              // Doppelte Adressen entfernen
            $sMailText      = $aMailData[$nDefIdx]['Text'];                                 // Text
            $sMailText      .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";   // Text erweitern (Schiffsname)
            $sSubject       = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;           // Betreff festlegen
            $sAbsTyp        = "CI";                                                         // Absender Type
            break;

        case "InvoiceCorrection":                                   // DB ID 17 = Storno
            $sContractId    = GetContractIdByContractDbId($nContrRefId);    // Contract Id ermitteln
            $sVesselname    = GetShipnameByContractId($nContrRefId);        // Vessel Name ermitteln
            $sIntRefNo      = GetInternalRefNoByContractDbId($nContrRefId); // Interne Referenz No

            if ($sRoleId != CLIENT_MRQ)                             // SO + Pmsc Mail Adr ermitteln
            {
                $aMails         = GetMailEmpfaengerInvoice($nContrRefId, $sRoleId);

                if ((is_countable($aMails) ? count($aMails) : 0) == 0)
                    $aMails     = GetMailEmpfaengerBestehendenContract($nContrRefId, $sRoleId);

                $sMailEmpfAdr   = $aMails[$nDefIdx]['Email1'];      // Empfaenger zuordnen
                $sMailEmpfName  = $aMails[$nDefIdx]['Name1'];       // Namen zuordnen
            }
            else                                                    // MRQ nur Operation + Bookkeeping
            {
                $sMailEmpfAdr   = "";                               // Empfaenger zuordnen
                $sMailEmpfName  = "intern";                         // Namen zuordnen
            }

            if ($sIntRefNo != "")                                   // Int Ref vorhanden
                $sIntRefText = " - Internal Reference No: ".$sIntRefNo;

            $sMailText = $aMailData[$nDefIdx]['Text'];          // Text uebernehmen
            $sMailText .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ." ". $sIntRefText ."\n";    // Text erweitern
            $sSubject  = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;                                // Betreff festlegen

            $sMailEmpfAdr = trim((string) $sMailEmpfAdr);                    // Fuehrende und Folgende Blanks entfernen

            if ($sMailBookkeeping != "")                            // Buchhaltungsadresse vorhanden?
            {
                if ($sMailEmpfAdr != "")                            // Bereits Empfaenger eingetragen
                {
                    if (($nPos = strrpos($sMailEmpfAdr, ';', -1)) == (strlen($sMailEmpfAdr) - 1))
                        $sMailEmpfAdr = substr_replace($sMailEmpfAdr, "", -1);  // letztes ; entfernen

                    $sMailEmpfAdr .= ';'.$sMailBookkeeping.";";     // Buchhaltung anhaengen
                }
                else
                    $sMailEmpfAdr = $sMailBookkeeping.";";          // Buchhaltung anhaengen
            }

            $sInvAddPath    = "Documents/div/";             // Path
            $sInvAddFile    = "zahlungseingaenge_usd.pdf";  // Info File an jede Invoice
            $aAddArgs['Attachment'][]   = $sInvAddPath.'/'.$sInvAddFile;

            $sAbsTyp        = "CI";                                 // Absender Type
            break;

        case "PcaspCheckUrgentMail":                                // DB ID 18 = PCASP Check Urgent
            if ($sMailPcaspCheck != "")                             // Check eMail Adr vorhanden ?
                $sMailEmpfAdr   = $sMailPcaspCheck;                 // Mail Adr zuweisen

            $sMailText      = $aMailData[$nDefIdx]['Text'];         // Text anhaengen
            $sMailText  .= "\n\n PMSC : ". utf8_decode((string) GetPmscNameById($aAddArgs['PmscId'])) ."\n"; // Text erweitern
            $sMailText  .= "PCASP: ". $aAddArgs['PcaspName'] ."\n";                                 // Text erweitern

            $sSubject   = $aMailData[$nDefIdx]['Betreff'];          // Betreff festlegen
            $sAbsTyp    = "SYS";                                    // Absender Type
            break;

        case "InvoiceChange":                                       // DB ID 19 = Invoice wurde veraendert
            $sContractId = GetContractIdByContractDbId($nContrRefId);   // Contract Id ermitteln
            $sVesselname = GetShipnameByContractId($nContrRefId);       // Vessel Name ermitteln
            $sSubject  = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;            // Betreff festlegen
            $sMailText = $aMailData[$nDefIdx]['Text'];                                  // Text uebernehmen
            $sMailText .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ."\n";   // Text erweitern
            break;

        case "ProposalFileUpload":                                  // DB ID 20 = File wurde fuer Proposal hochgeladen
            $sContractId = GetContractIdByContractDbId($nContrRefId);   // Contract Id ermitteln
            $sVesselname = GetShipnameByContractId($nContrRefId);       // Vessel Name ermitteln
            $sSubject  = $aMailData[$nDefIdx]['Betreff']." - ".$sVesselname;            // Betreff festlegen
            $sMailText = $aMailData[$nDefIdx]['Text'];                                  // Text uebernehmen
            $sMailText .= "\n\n Contract: ". $sContractId ." - ". $sVesselname ."\n";   // Text erweitern
            break;

        default:                                                    // Default (Fehler)
            break;
    } // switch


//---
//- Mail Verarbeitung
//---

    if ($aMailData[$nDefIdx]['Mrq'] == 1)                           // Kopie an MRQ
    {
        if ($sMailOperations != "")                                 // Wenn Mail Adr Operations vorhanden
        {
            $sMailEmpfAdr = trim((string) $sMailEmpfAdr);                    // Fuehrende und Folgende Blanks entfernen

            if ($sMailEmpfAdr != "")                                // Bereits Empfaenger eingetragen
            {
                if (($nPos = strrpos($sMailEmpfAdr, ';', -1)) == (strlen($sMailEmpfAdr) - 1))
                    $sMailEmpfAdr = substr_replace($sMailEmpfAdr, "", -1);  // letztes ; entfernen

                $sMailEmpfAdr .= ';'.$sMailOperations.";";          // Operations anhaengen
            }
            else
                $sMailEmpfAdr = $sMailOperations.";";               // Operations anhaengen
        }
    }

    if ($sMailEmpfAdr != "")                                        // Mail Empfaenger vorhanden
    {
        if ($bProtModus == true)
        {
            ProtocN("LIB: sMailEmpfAdr", $sMailEmpfAdr, false, __FUNCTION__, __LINE__, "mail.log");
            ProtocN("LIB: sBccEmpfAdr",  $sBccEmpfAdr,  false, __FUNCTION__, __LINE__, "mail.log");
        }

        $sText = "Mail send to: ". $sMailEmpfName ." - ". $sMailEmpfAdr ."";
        $sSubject == "" ? $sSubject = $aMailData[$nDefIdx]['Betreff'] : "";     // Betreff festlegen
        $nUrgent == 1 ? $sSubject = "--URGENT-- ".$sSubject : "";   // Urgent in Subject

        if ($bSendMail == 1)                                        // Mail versenden
        {
            ProtocN("LIB: vor -------------------> PostMail", "",   false, __FUNCTION__, __LINE__, "mail.log");
            $sMsg = PostMail($sMailEmpfAdr, "", $sBccEmpfAdr, $sSubject, $sMailText, $nContrRefId, $sAbsTyp, $aAddArgs, $bDbProtoc);
            ProtocN("LIB: nach ------------------> PostMail", "",   false, __FUNCTION__, __LINE__, "mail.log");
        }

        if (($bSendMail == 1) &&
            ($bActivateTestEmail == 1))
            echo "<script type='text/javascript'> alert('eMail Testmode: Send Mail to ". $sTestEmailAddress ." instead ". $sText ."'); </script>";
    }
    else
        $sMsg = "ERROR - Found no Mail receiver!";

    if ($bProtModus == true)
    {
        ProtocN("LIB: sSubject",     $sSubject,             false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: sMailText",    $sMailText,            false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: sPath",        $aAddArgs['Path'],     false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: sFileName",    $aAddArgs['FileName'], false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: Attachment",   print_r($aAddArgs['Attachment'], true), false, __FUNCTION__, __LINE__, "mail.log");
        ProtocN("LIB: E -------------------------------------->", "",       false, __FUNCTION__, __LINE__, "mail.log");
    }

    return $sMsg;
} // SendEmailAlert()


//---------------------------------------------------------------------------
//- Name        :   SendInfoMail                                            -
//- Descript    :   Sendet eine Info Mail                                   -
//- Args        :   (string) $sMailTyp      - Mailtyp                       -
//-                 (int)    $nContrRefId   - Contract DB ID                -
//-                 (string) $sCoId         - Contract ID                   -
//-                 (string) $sRoleID       - Role                          -
//- Ret-Values  :   (string) $sMsg          - Mail Message                  -
//- created     :   31.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SendInfoMail($sMailTyp, $nContrRefId, $sCoId, $sRoleID, $sFlag = "", $sInfoText = "")
{
    $sMailText = null;
    global $bSqlExecAUS;                                            // DB Schreiben deaktiviert
    global $bSendMail;                                              // Mail versenden?
    global $sMailIntern1;                                           // Mail Intern 1
    global $sMailIntern2;                                           // Mail Intern 2
    global $bActivateTestEmail;                                     // Test Email Adresse aktivieren
    global $sTestEmailAddress;                                      // Test Email Adresse

    $sMailEmpfName   = "";
    $sMailEmpfaenger = "";
    $sMsg            = "";
    $aMails          = [];

    if ($bSqlExecAUS == true)
        return $sMsg;

    if ($bSendMail == false)                                        // Mail deaktiviert
        printf("<h1> TESTMODUS ... Es wird keine eMail versandt </h1><br>\n");

    switch ($sMailTyp)
    {
        case "SCM":                                                 // Specific contract modifications
            $aMails = GetMailEmpfaengerMrq("edit_intern");          // MRQ eMail Adressen einlesen

            foreach ($aMails AS $aMailsEntry)                       // alle Empfaenger
            {
                $sMailEmpfaenger .= $aMailsEntry['eMail'].";";      // verketten
            } // foreach

            $sMailText = "Please do NOT respond to this message. Thank you.\n\n";
            $sMailText .= "Contract: ". $sCoId . " - Specific contract modifications changed!";
            ProtocN("LIB - SCM: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
            break;

        default:
            break;
    } // switch

    ProtocN("LIB - vor PostMail: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");

    if ($sMailEmpfaenger != "")
    {
        $sText = "Mail send to: ". $sMailEmpfName ." - ". $sMailEmpfaenger ."";

        if ($bSendMail == true)                                     // Mail versenden
            $sMsg = PostMail($sMailEmpfaenger, "", "", "Contract Information", $sMailText, $nContrRefId, "CI");
        else
            echo "<script type='text/javascript'> alert('TEST: NO eMail SEND to ". $sMailEmpfaenger ." with ". $sMailText ."'); </script>";

        if (($bSendMail == true) && ($bActivateTestEmail == 1))
            echo "<script type='text/javascript'> alert('eMail Testmode: Send Mail to ". $sTestEmailAddress ." instead ". $sText ."'); </script>";
        else
            echo "<script type='text/javascript'> alert('". $sText ."'); </script>";
    }
    else
        $sMsg = "ERROR - Found no Mail receiver!";

    return $sMsg;
} // SendInfoMail()


//---------------------------------------------------------------------------
//- Name        :   Send2Export                                             -
//- Descript    :   Erzeugt das Datei oeffnen/speichern Fenster im Browser  -
//- Args        :   (string) $sFile - File                                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :   10.02.2014 - B. Fischer                                 -
//- change      :   13.02.2014 - B. Fischer                                 -
//-                     - MIME Typen ermitteln und senden                   -
//---------------------------------------------------------------------------

function Send2Export($sFile)
{
    $sExpDate = $sDatum = date('d m Y H i', mktime(0, (date("i") + 10), 0, date("m"), date("d"), date("Y")));
    $aBrowser = get_browser(null, true);
    if ((isset($_SERVER['HTTP_USER_AGENT']) && strpos((string) $_SERVER['HTTP_USER_AGENT'],'MSIE')) ||
        ($aBrowser['browser'] == "IE"))
    {
        header('Content-Disposition: inline; filename="'. $sFile .'"');
        header("Expires: 0");
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Cache-Control: private');                           // required for certain browsers
        header('Content-Type: application/octet-stream');
        header('Content-Type: application/force-download');
        header('Content-Description: File Transfer');
        header('Content-Length: '. filesize($sFile) .'');
        header('Content-Transfer-Encoding: binary');
    }
    else
    {
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: '. $sExpDate .' GMT');
        header('Content-Disposition: attachment; filename="'. $sFile .'"');
    }

    $sExtension = strtoupper((string) GetExtension($sFile));

    switch ($sExtension)
    {
        case "DOC":
            header('Content-type: application/msword');
            break;

        case "DOCX":
            header('Content-type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
            break;

        case "GIF":
            header('Content-type: image/gif');
            break;

        case "JPG":
        case "JPEG":
            header('Content-type: image/jpeg');
            break;

        case "PDF":
            header('Content-type: application/pdf');
            break;

        case "XLS":
        case "XLSX":
            header('Content-type: image/jpeg');
            break;
    }

    readfile("$sFile");
} // Send2Export()


//---------------------------------------------------------------------------
//- Name        :   SendSystemInfoMail                                      -
//- Descript    :   Sendet eine Systeminfo Mail an die Admins               -
//- Args        :   (string) $sReason   - Grun                              -
//- Ret-Values  :   (string) $sMsg      - Message                           -
//- created     :   22.04.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SendSystemInfoMail($sReason)
{
    $sMailEmpfaenger = null;
    $sBetreff = null;
    $sText = null;
    $sMsg = "";

    $aMails = GetMailEmpfaengerMrq("admin");                        // MRQ eMail Adressen einlesen

    foreach ($aMails AS $aMailsEntry)                               // alle Empfaenger
    {
        $sMailEmpfaenger .= $aMailsEntry['eMail'].";";              // verketten
    } // foreach

    switch ($sReason)
    {
        case "MaxFalseLogin":
            $sBetreff = "MRQ - Max false logins";
            $sText = "Maximum number of wrong login has been exceeded! System closed!";
            $sType = "SYS";
            break;

        default:
            $sType = "ANY";
            break;
    } // switch

    $sMsg = _SendeMail($sMailEmpfaenger, "", "", $sBetreff, $sText, $sType);

    return $sMsg;
} // SendSystemInfoMail()


//---------------------------------------------------------------------------
//- Name        :   SetIssue2Invoice                                        -
//- Descript    :   Issue Zeitstempel in Invoice Tabelle eintragen          -
//- Args        :   (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = final, false = Prov-
//-                 (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//-                 (string) $sPath             - Pfad                      -
//-                 (string) $sFilename         - Invoice Filename          -
//-                 (int)    $nReceiver         - Receiver (Role)           -
//- Ret-Values  :   keine (void)                                            -
//- created     :   16.08.2013 - B. Fischer                                 -
//- change      :   19.08.2013 - B. Fischer                                 -
//-                     - $aInvoiceAmount  zugefuegt                        -
//-                 20.08.2013 - B. Fischer                                 -
//-                     - $sFilename zugefuegt                              -
//-                 18.10.2013 - B. Fischer                                 -
//-                     - nReceiver zugefuegt. Getrennte Filename Pmsc / So -
//-                 18.06.2014 - B. Fischer                                 -
//-                     - $nTaxDutySum auf 0 setzen, wenn nicht erfasst     -
//-                 11.08.2015 - B. Fischer                                 -
//-                     - SendEmailAlert() eingebunden                      -
//-                  5.09.2015 - B. Fischer                                 -
//-                     - SendEmailAlert(10  mit Role Client_Reeder         -
//---------------------------------------------------------------------------

function SetIssue2Invoice($nInvoiceId, $nContractRefId, $bFinal, $aInvoiceAmount, $sPath, $sFilename, $nReceiver)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $sSetAdd = "";

    $sTable = $bFinal == true ? "InvoiceFinal" : "InvoiceProvisional";

    if ($nReceiver == CLIENT_PMSC)
    {
        $sInvoiceDateDbField = "InvoiceDatePmsc";
        $sFileNameDbField = "FilenamePmsc";
    }
    else
    {
        $sInvoiceDateDbField = "InvoiceDateSo";
        $sFileNameDbField = "FilenameSo";
        $nTaxDutySum = ($aInvoiceAmount['TaxDutySum'] == "") ? 0 : $aInvoiceAmount['TaxDutySum'];

        if ($bFinal == true)
        {
            $sSetAdd = ", GrandTotal = ". $aInvoiceAmount['GrandTotal'] ."
                        , TaxDutySum = ". $nTaxDutySum ."
                        , Locked     = 1";
        }
    }

    $sSqlInvoice = "    UPDATE  ". $sTable ."
                        SET     Issued                       = CURRENT_TIMESTAMP
                                , InvoiceAmountSo            = ". $aInvoiceAmount['InvoiceAmountSo'] ."
                                , InvoiceAmountPmsc          = ". $aInvoiceAmount['InvoiceAmountPmsc'] ."
                                , InvoiceAmountMrq           = ". $aInvoiceAmount['InvoiceAmountMrq'] ."
                                , DiffProz                   = ". $aInvoiceAmount['DiffProz'] ."
                                , ". $sFileNameDbField ."    = '". $sFilename ."'
                                , ". $sInvoiceDateDbField ." = CURRENT_TIMESTAMP
                                ". $sSetAdd ."

                        WHERE   ID  = ". $nInvoiceId ."
                                AND ContractRefID = ". $nContractRefId ."
                    ;";
    //protocPdf("LIB - SetIssue2Invoice: sSqlInvoice", $sSqlInvoice, "test.log");

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSqlInvoice);
        unset($db);

        if ($aDbResult == false)
        {
            protoc("SetIssue2Invoice: Problems occurred when saving", $sSqlInvoice, "Err.log");
        }
        else
        {
            $aAddArgs = [];                                    // Argumentenarray anlegen
            $aAddArgs['Path']       = $sPath;                       // Pfad -> array
            $aAddArgs['FileName']   = $sFilename;                   // Invoice -> array
            $aAddArgs['InvoiceId']  = $nInvoiceId;                  // Invoice Id -> array
            SendEmailAlert(10, $nContractRefId, "", CLIENT_REEDER, __FUNCTION__, __LINE__, $aAddArgs); // 10 = NewCreditNote Alert
        }
    }
    else
        protocPdf("LIB - SetIssue2Invoice: sSqlInvoice", $sSqlInvoice, "test.log");
} // SetIssue2Invoice()


//---------------------------------------------------------------------------
//- Name        :   ShowArray                                               -
//- Descript    :   Ausgabe eines Arrays in Listenform                      -
//- Args        :   (array) $aArray      - Array                            -
//-                 (string) $sArrayName - Arrayname                        -
//- Ret-Values  :   keine (void)                                            -
//- created     :   23.06.2010 - B. Fischer                                 -
//- Changes     :                                                           -
//---------------------------------------------------------------------------

function ShowArray($aArray, $sArrayName)
{
    printf("<br><H3>". $sArrayName. "</H3>\n");
    printf("<ol>\n");
    foreach($aArray as $nKey => $sValue)
        printf("\t<li>(%s)</li>\n", print_r($sValue, true));
    printf("</ol>\n");
    printf("<br><hr><br>\n");
} // ShowArray()


//---------------------------------------------------------------------------
//- Name        :   ShowSystemMsg                                           -
//- Descript    :   Auslesen und Anzeigen einer System Nachricht auf dem    -
//-                     Bildschirm.                                         -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   13.10.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function ShowSystemMsg()
{
    $sSysMsg = "";

    $sSql = "   SELECT  Message FROM SystemMsg WHERE Status = 1;";
    $db = new db();
    $aDbData = $db->GetSqlValue($sSql, $sSysMsg);
    unset($db);

    return $sSysMsg;
} // ShowSystemMsg()


//---------------------------------------------------------------------------
//- Name        :   ShowUserMsg                                             -
//- Descript    :   Auslesen und anzeigen der User Nachricht auf dem Bild-  -
//-                     schirm.                                             -
//- Args        :   (int)    $nUID          - User ID                       -
//-                 (int)    $nSpaltenAnz   - Spaltenanzahl                 -
//- Ret-Values  :   keine (void)                                            -
//- created     :   10.10.2011 - B. Fischer                                 -
//- changes     :   14.10.2014 - B. Fischer                                 -
//-                     - $nSpaltenAnz zugefuegt                            -                                                       -
//---------------------------------------------------------------------------

function ShowUserMsg($nUID, $nSpaltenAnz)
{
    $sSql = "   SELECT  MsgID, Message FROM UserMsg WHERE UserID = ". $nUID ." AND Status = 1;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db = new db();
    $aUserMsg = $db->GetDBAssoc($sSql);

    if ($db->num_rows() > 0)                                        //  Datenbankeintrag gefunden ?
    {
        foreach ($aUserMsg AS $aMsg)                                // Einzeln anzreigen
        {
            echo "<TR>\n";
            HtmlMakeLabel($aMsg['MsgID'].'. '.$aMsg['Message'], "textmsg_usr_blau_b", "", ($nSpaltenAnz - 1));      // Label anzeigen
            HtmlMakeInputField("usrmsg", "button", "button_small", "seen", false, "background-color:Gainsboro;", "", "onclick=\"location.href='Menu.php?B=". $nMenuID ."&r=1&rid=". $aMsg['MsgID'] ."';\"", 1);
            echo "</TR>\n";
        } // foreach
    }
    unset($db);
} // ShowUserMsg()


//---------------------------------------------------------------------------
//- Name        :   SplitEmailAdress                                        -
//- Descript    :   Email Adress String in einzelne eMail Adressen          -
//-                 stueckeln                                               -
//-                                                                         -
//- Beispiel    :   $aEmailAdrArray = SplitEmailAdress($eMailAdrString)     -
//-                 Erzeugt ein Array mit einzelnen Adressen                -
//-                 Die eMail Adressen muessen ';' separiert sein           -
//-                                                                         -
//- Args        :   (string) $sEmailAdrString   - eMail Adress String       -
//- Ret-Values  :   (array)  $aEmailAdrs        - eMail Adress Array        -
//- created     :   20.03.2019 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SplitEmailAdress($sEmailAdrString)
{
    $aEmailAdrs = preg_split('/[\;]+/', (string) $sEmailAdrString, -1, PREG_SPLIT_DELIM_CAPTURE);
    return $aEmailAdrs;
} // SplitEmailAdress()


//---------------------------------------------------------------------------
//- Name        :   sqlPrepareDate                                          -
//- Descript    :   gibt einen String zurueck, mit dem ein Datum direkt in  -
//-                 die SQL DB geschrieben werden kann.                     -
//-                 Es wird das Datum im deutschen format Erwartet!         -
//-                                                                         -
//- Beispiel    :   sqlPrepareDate("7.1.2015", "4:5:6");                    -
//-                 Erzeugt  2015-01-07 04:05:06                            -
//-                                                                         -
//- Args        :   (string) $date      - Datum                             -
//-                 (string) $sAddTime  - Additional Time                   -
//- Ret-Values  :   (string) $sRet      - Datum/Zeit im SQL Format          -
//- created     :    7.01.2015 - B. Fischer                                 -
//- change      :   19.09.2016 - B. Fischer                                 -
//-                     - Von split() auf preg_split() umgestellt           -
//---------------------------------------------------------------------------

function sqlPrepareDate($sDate, $sAddTime = "", $bDateOnly = false)
{
    if (trim((string) $sDate) == "")
        $sRet = "NULL";
    else
    {
        $aDatum = preg_split('/[\:\.\-\/]+/', (string) $sDate, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($bDateOnly == false)
            $aZeit = preg_split('/[\:\.\-\/]+/', (string) $sAddTime, -1, PREG_SPLIT_DELIM_CAPTURE);


// --- Als String speichern in MySql, String in die einzelnen INSERT/UPDATE Funktionen gelegt.
        if ($bDateOnly == false) {
            $hours = $aZeit[0];
            $minutes = $aZeit[1];
            $seconds = $aZeit[2] ?? "00";
            $sRet = sprintf("'%04d-%02d-%02d %02d:%02d:%02d'", $aDatum[2], $aDatum[1], $aDatum[0], $hours, $minutes, $seconds);
        }
        else
            $sRet = sprintf("'%04d-%02d-%02d'", $aDatum[2], $aDatum[1], $aDatum[0]);
    }
    return $sRet;
} // sqlPrepareDate()


//---------------------------------------------------------------------------
//- Name        :   SystemOeffnen                                           -
//- Descript    :   Systemstatus auf "Offen" setzen                         -
//-                     Das System wird fuer jeden Zugang geoeffnet         -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void))                                           -
//- created     :   17.07.2009 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SystemOeffnen()
{
    $sSql = "UPDATE config SET system_activ = True WHERE ConfID = 1;";
    $db = new db();
    $dummy = $db->execute($sSql);
    unset($db);
} // SystemOeffnen()


//---------------------------------------------------------------------------
//- Name        :   SystemSperren                                           -
//- Descript    :   Systemstatus auf "geschlossen" setzen                   -
//-                     Das System wird fuer jeden Zugang gesperrt          -
//-                     z.B. Bei Systemwartung oder wegen Hackerangriff     -
//- Args        :   keine (void)                                            -
//- Ret-Values  :   keine (void))                                           -
//- created     :   17.07.2009 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SystemSperren()
{
    $sSql = "UPDATE config SET system_activ = False WHERE ConfID = 1;";
    $db = new db();
    $dummy = $db->execute($sSql);
    unset($db);
} // SystemSperren()


//---------------------------------------------------------------------------
//- Name        :   WriteLoginProtokoll                                     -
//- Descript    :   Protokolliert die Logins                                -
//- Args        :   (string) $sName         - Loginname                     -
//-                 (string) $sPw           - Password                      -
//-                 (int)    $nCompId       - Company ID                    -
//-                 (string) $sRemoteIp     - $_SERVER['REMOTE_PORT']       -
//-                 (string) $sRemotePort   - $_SERVER['REMOTE_PORT']       -
//-                 (bool)   $bStatus       - Login  ok / fehler            -
//- Ret-Values  :   (void) keine                                            -
//- created     :   17.07.2009 - B. Fischer                                 -
//- changes     :   28.05.2014 - B. Fischer                                 -
//-                     - $sRemoteIp + $sRemotePort zugefuegt               -
//-                  5.10.2017 - B. Fischer                                 -
//-                     - $nCompId zugefuegt                                -
//---------------------------------------------------------------------------

function WriteLoginProtokoll($sName, $sPw, $nCompId, $sRemoteIp, $sRemotePort, $bStatus)
{
    $bStatus == true ? $bStatus = 1 : $bStatus = 0;
    $nCompanyName = $nCompId > 0 ? MSSqlRealEscapeString(GetCompanyNameById($nCompId)) : "";

    $sSql = "   INSERT INTO user_logins
                            (
                                name
                                , password
                                , logindatetime
                                , Company
                                , RemoteIP
                                , RemotePort
                                , status
                            )
                    VALUES  (
                                '". $sName ."'
                                , '". $sPw ."'
                                , CURRENT_TIMESTAMP
                                , '". $nCompanyName ."'
                                , '". $sRemoteIp ."'
                                , '". $sRemotePort ."'
                                , ". $bStatus ."
                                );
            ";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db     = new db();
    $dummy  = $db->execute($sSql);
    unset($db);
} // WriteLoginProtokoll()


//---------------------------------------------------------------------------
//- Name        :   WriteStProt                                             -
//- Descript    :   Stammprotokolleintrag schreiben                         -
//- Args        :   (string) $sText - Protokolleintragstext                 -
//- Ret-Values  :   (void) keine                                            -
//- created     :   10.07.2009 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function WriteStProt($sText)
{
    $sDatum = date("d.m.Y H:i:s");
    $sUser  = $_SESSION['whoiswho'];
    $sPosition  = "";
    $nNeueDbID  = 0;

    $sText = MSSqlRealEscapeString($sText);

    $sSql = "INSERT INTO stammlog (Zeitstempel, Benutzer, Erledigt, Logtext)
                    VALUES (CURRENT_TIMESTAMP, '". $sUser ."', FALSE, '". $sText ."');";

    $db        = new db();
    $aDbResult = $db->execute($sSql);

    if ($aDbResult == false)
    {
        ProtocN("LIB: Problems occurred when Execute. sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
        protoc("Problems occurred when saving Stammprotokoll<br>", "");
        return false;
    }

    $nNeueDbID  = $db->insert_id();
    unset($db);

    $sSqlPosition = "SELECT position FROM lov_user WHERE LoginName='". $sUser ."';";
    //ProtocN("LIB: sSqlPosition", $sSqlPosition, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetSqlValue($sSqlPosition, $sPosition);
    unset($db);

    if ($sPosition == "admin")                      // Admin schreibt kein Protokolleintrag
    {
        $sErledigt  = true;
        $sErlAm     = "CURRENT_TIMESTAMP";
        $sSql = "   UPDATE  stammlog
                    SET     Erledigt = '". $sErledigt ."', Erl_Am = ". $sErlAm .", Erl_Von = '". $sUser ."'
                    WHERE   ID=". $nNeueDbID .";";
        //protoc("LIB - WriteStProt: $sSql", $sSql, DEBUG_LOGFILE);

        $db        = new db();
        $aDbResult = $db->execute($sSql);
        unset($db);

        if ($aDbResult == false)
        {
            ProtocN("LIB: Problems occurred when Execute. sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
            protoc("Problems occurred when saving Stammprotokoll<br>", "");
            return false;
        }
    }
} // WriteStProt()


//---------------------------------------------------------------------------
//- Name        :   WriteToDoEntry                                          -
//- Descript    :   Schreibt einen Eintrag in das ToDo                      -
//- Args        :   (string) $sInfoText     - ToDo Text                     -
//-                 (string) $sAccount      - Account (Role)                -
//- Ret-Values  :   keine (void)                                            -
//- created     :   27.11.2013 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function WriteToDoEntry($sInfoText, $sAccount)
{
    $sSql = "INSERT INTO MrqToDo
                                (   CreateDate
                                    , InfoText
                                    , Account
                                )
                         VALUES
                                (
                                    CURRENT_TIMESTAMP
                                    , '". $sInfoText ."'
                                    , '". $sAccount ."'
                                )
            ;";
    //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aDbResult  = $db->execute($sSql);
    unset($db);
} // WriteToDoEntry()


//---------------------------------------------------------------------------
//- Name        :   ZipFile                                                 -
//- Descript    :   Eine Datei in ein ZIP Archive umwandeln                 -
//- Args        :   (string) $sPath         - Pfad                          -
//-                 (string) $sFilename     - Datei                         -
//- Ret-Values  :   (string) $sZipPathFile  - Datei inkl. Pfad              -
//- created     :    2.10.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function ZipFile($sPath, $sFilename)
{
    $sZipFilename = null;
    $pZip = new ZipArchive();

    if (($nPos = strrpos((string) $sFilename, '.')) != false)
        $sZipFilename = substr_replace($sFilename, ".ZIP", $nPos);

    $sZipPathFile = $sPath.$sZipFilename;

    if ($pZip->open($sZipPathFile, ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE) === true)
    {
        $sAddFile = $sPath.$sFilename;
        $pZip->addFile($sAddFile);
        $pZip->close();
    }
    return $sZipPathFile;
} // ZipFile()


?>
