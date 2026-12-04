import { useContext } from "react";
import { HotelContentContext } from "./HotelContentContext.js";

export function useHotelContent() {
  const context = useContext(HotelContentContext);
  if (!context) {
    throw new Error(
      "useHotelContent must be used inside HotelContentProvider.",
    );
  }
  return context;
}
