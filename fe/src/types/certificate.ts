export type CertificateCategory = "technical" | "competition" | "activity";

export interface CertificateItem {
  id: number;
  title: string;
  issuer: string;
  category: CertificateCategory | string;
  issuedYear: string;
  credentialId: string;
  credentialUrl: string;
  fileUrl: string;
}
