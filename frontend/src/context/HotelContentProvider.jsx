import { useEffect, useState } from "react";
import {
  defaultHotelSettings,
  hotelExperiences,
  hotelFaqs,
  hotelPosts,
  hotelRooms,
} from "../data/hotel.js";
import { fetchHotelContent } from "../services/hotelApi.js";
import { HotelContentContext } from "./HotelContentContext.js";

const initialContent = {
  rooms: hotelRooms,
  experiences: hotelExperiences,
  faqs: hotelFaqs,
  posts: hotelPosts,
  pages: [],
  settings: defaultHotelSettings,
  aboutPage: null,
  contactPage: null,
  errors: [],
  isConnected: false,
  isLoading: true,
};

export default function HotelContentProvider({ children }) {
  const [content, setContent] = useState(initialContent);

  useEffect(() => {
    let active = true;

    fetchHotelContent()
      .then((result) => {
        if (active) {
          setContent({
            ...result,
            faqs:
              result.faqs.length > 0 || result.errors.length === 0
                ? result.faqs
                : hotelFaqs,
            posts:
              result.posts.length > 0 || result.errors.length === 0
                ? result.posts
                : hotelPosts,
            isLoading: false,
          });
        }
      })
      .catch((error) => {
        if (active) {
          setContent({
            ...initialContent,
            errors: [error.message],
            isLoading: false,
          });
        }
      });

    return () => {
      active = false;
    };
  }, []);

  return (
    <HotelContentContext.Provider value={content}>
      {children}
    </HotelContentContext.Provider>
  );
}
