import { format, formatDistanceToNow } from "date-fns";
import { id } from "date-fns/locale";

export const formatRupiah = (number: number) => {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  }).format(number);
};

export const formatDate = (date: string | Date, formatStr: string = "PPP") => {
  return format(new Date(date), formatStr, { locale: id });
};

export const timeAgo = (date: string | Date) => {
  return formatDistanceToNow(new Date(date), { addSuffix: true, locale: id });
};

export const truncateText = (text: string, length: number) => {
  if (text.length <= length) return text;
  return text.substring(0, length) + "...";
};

export const generateSlug = (text: string) => {
  return text
    .toLowerCase()
    .replace(/[^\w ]+/g, "")
    .replace(/ +/g, "-");
};

export const getInitials = (name: string) => {
  return name
    .split(" ")
    .map((n) => n[0])
    .join("")
    .toUpperCase();
};

export const calculateRatingDistribution = (reviews: { rating: number }[]) => {
  const distribution = { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
  const total = reviews.length;
  if (total === 0) return distribution;

  reviews.forEach((r) => {
    distribution[r.rating as keyof typeof distribution]++;
  });

  return Object.keys(distribution).reduce((acc, key) => {
    acc[key as unknown as keyof typeof distribution] = 
      (distribution[key as unknown as keyof typeof distribution] / total) * 100;
    return acc;
  }, { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 });
};
